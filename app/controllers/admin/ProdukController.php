<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class ProdukController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        require_once MODEL_PATH . '/Produk.php';
        $produkModel = new \App\Models\Produk();
        $produkList = $produkModel->findAll();
        // Get variant count + min price for each product
        $db = Database::getInstance();
        foreach ($produkList as &$p) {
            $info = $db->fetch(
                "SELECT COUNT(*) as total_varian, MIN(v.harga) as min_harga, COALESCE(SUM(s.jumlah),0) as total_stok
                 FROM varian v LEFT JOIN stok s ON v.varian_id = s.varian_id
                 WHERE v.produk_id = ?",
                [$p->produk_id]
            );
            $p->total_varian = $info->total_varian;
            $p->min_harga = $info->min_harga;
            $p->total_stok = $info->total_stok;
        }
        unset($p);
        $this->view('admin/produk/index', [
            'title' => 'Kelola Produk',
            'produkList' => $produkList,
        ]);
    }

    private function resolveAndValidateCategories(array $post, \App\Models\Kategori $kategoriModel): array
    {
        $grouped = $kategoriModel->findAllGroupedByJenis();

        $brandId = (int)($post['kategori_brand'] ?? 0);
        $genderId = (int)($post['kategori_gender'] ?? 0);
        $kemasanRaw = $post['kategori_kemasan'] ?? [];
        if (!is_array($kemasanRaw)) {
            $kemasanRaw = [$kemasanRaw];
        }
        $kemasanIds = array_values(array_unique(array_filter(
            array_map('intval', $kemasanRaw),
            fn($v) => $v > 0
        )));

        // Indeks cepat kategori per jenis
        $byJenisId = [
            'brand' => [],
            'gender' => [],
            'kemasan' => [],
        ];
        foreach ($grouped as $jenis => $items) {
            foreach ($items as $kat) {
                $byJenisId[$jenis][(int)$kat->kategori_id] = $kat;
            }
        }

        // Validasi Brand (wajib 1)
        if (empty($byJenisId['brand'])) {
            return ['ok' => false, 'error' => 'Belum ada kategori Brand. Tambahkan terlebih dahulu di menu Kategori.'];
        }
        if ($brandId <= 0 || !isset($byJenisId['brand'][$brandId])) {
            return ['ok' => false, 'error' => 'Kategori Brand wajib dipilih dengan benar.'];
        }
        $brandName = $byJenisId['brand'][$brandId]->nama_kategori;

        // Validasi Gender (wajib 1 jika kategori gender tersedia)
        if (!empty($byJenisId['gender'])) {
            if ($genderId <= 0 || !isset($byJenisId['gender'][$genderId])) {
                return ['ok' => false, 'error' => 'Kategori Gender wajib dipilih dengan benar.'];
            }
        } elseif ($genderId > 0) {
            return ['ok' => false, 'error' => 'Kategori Gender tidak valid.'];
        }

        // Validasi Kemasan (wajib minimal 1 jika kategori kemasan tersedia, boleh lebih dari 1)
        $validKemasanIds = [];
        foreach ($kemasanIds as $kid) {
            if (!isset($byJenisId['kemasan'][$kid])) {
                return ['ok' => false, 'error' => 'Salah satu kategori Kemasan yang dipilih tidak valid.'];
            }
            $validKemasanIds[] = $kid;
        }
        if (!empty($byJenisId['kemasan']) && empty($validKemasanIds)) {
            return ['ok' => false, 'error' => 'Pilih minimal 1 kategori Kemasan.'];
        }

        $allKategoriIds = [$brandId];
        if ($genderId > 0) {
            $allKategoriIds[] = $genderId;
        }
        foreach ($validKemasanIds as $kid) {
            $allKategoriIds[] = $kid;
        }

        return [
            'ok' => true,
            'brand_id' => $brandId,
            'brand_name' => $brandName,
            'kategori_ids' => array_values(array_unique($allKategoriIds)),
        ];
    }

    public function tambah(): void
    {
        Auth::requireAdmin();
        require_once MODEL_PATH . '/Kategori.php';
        $kategoriModel = new \App\Models\Kategori();
        $this->view('admin/produk/form', [
            'title' => 'Tambah Produk Baru',
            'produk' => null,
            'varian' => [],
            'kategoriByJenis' => $kategoriModel->findAllGroupedByJenis(),
            'selectedKategori' => [
                'brand' => 0,
                'gender' => 0,
                'kemasan' => [],
            ],
            'formAction' => APP_URL . '/admin/produk/simpan',
        ]);
    }

    public function simpan(): void
    {
        Auth::requireAdmin();
        require_once MODEL_PATH . '/Kategori.php';
        require_once MODEL_PATH . '/Produk.php';

        $db = Database::getInstance();
        $kategoriModel = new \App\Models\Kategori();
        $produkModel = new \App\Models\Produk();

        $nama = trim($_POST['nama_parfum'] ?? '');
        $deskripsi = trim($_POST['deskripsi_aroma'] ?? '');
        $status = $_POST['status'] ?? 'aktif';
        $varianUkuran = $_POST['varian_ukuran'] ?? [];
        $varianHarga = $_POST['varian_harga'] ?? [];

        if (empty($nama)) {
            Session::flash('error', 'Nama parfum wajib diisi.');
            $this->redirect('admin/produk/tambah');
        }

        $catResult = $this->resolveAndValidateCategories($_POST, $kategoriModel);
        if (!$catResult['ok']) {
            Session::flash('error', $catResult['error']);
            $this->redirect('admin/produk/tambah');
        }

        $brandId = $catResult['brand_id'];
        $brand = $catResult['brand_name'];
        $kategoriIds = $catResult['kategori_ids'];

        // Gambar berupa URL
        $gambar = trim($_POST['gambar'] ?? '') ?: null;

        try {
            $db->beginTransaction();

            // Insert produk (kategori_id disinkronkan ke kategori brand utama)
            $db->execute(
                "INSERT INTO produk (kategori_id, pengguna_id, nama_parfum, brand, deskripsi_aroma, gambar, status) VALUES (?, ?, ?, ?, ?, ?, ?)",
                [$brandId, Auth::adminId(), $nama, $brand, $deskripsi ?: null, $gambar, $status]
            );
            $produkId = (int) $db->lastInsertId();

            // Simpan semua kategori produk (Brand, Gender, Kemasan)
            $produkModel->syncKategori($produkId, $kategoriIds);

            // Insert variants + stock
            for ($i = 0; $i < count($varianUkuran); $i++) {
                $uk = (int)($varianUkuran[$i] ?? 0);
                $hr = (float)($varianHarga[$i] ?? 0);
                if ($uk <= 0 || $hr <= 0) continue;

                $db->execute(
                    "INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES (?, ?, ?)",
                    [$produkId, $uk, $hr]
                );
                $varianId = (int) $db->lastInsertId();
                $db->execute(
                    "INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES (?, 0, 5)",
                    [$varianId]
                );
            }

            $db->commit();
            Session::flash('success', 'Produk berhasil ditambahkan.');
        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            Session::flash('error', 'Gagal menyimpan produk: ' . $e->getMessage());
        }

        $this->redirect('admin/produk');
    }

    public function edit(string $id): void
    {
        Auth::requireAdmin();
        require_once MODEL_PATH . '/Produk.php';
        require_once MODEL_PATH . '/Kategori.php';
        require_once MODEL_PATH . '/Varian.php';

        $produkModel = new \App\Models\Produk();
        $produk = $produkModel->findById((int)$id);
        if (!$produk) {
            Session::flash('error', 'Produk tidak ditemukan.');
            $this->redirect('admin/produk');
        }

        $varianModel = new \App\Models\Varian();
        $kategoriModel = new \App\Models\Kategori();
        $kategoriByJenis = $kategoriModel->findAllGroupedByJenis();

        $selectedKategori = [
            'brand' => 0,
            'gender' => 0,
            'kemasan' => [],
        ];
        foreach ($produk->kategori_list ?? [] as $kat) {
            if ($kat->jenis === 'brand') {
                $selectedKategori['brand'] = (int)$kat->kategori_id;
            } elseif ($kat->jenis === 'gender') {
                $selectedKategori['gender'] = (int)$kat->kategori_id;
            } elseif ($kat->jenis === 'kemasan') {
                $selectedKategori['kemasan'][] = (int)$kat->kategori_id;
            }
        }
        // Fallback jika produk lama belum memiliki relasi brand namun punya nama brand cocok
        if ($selectedKategori['brand'] === 0 && !empty($produk->brand)) {
            foreach ($kategoriByJenis['brand'] as $bKat) {
                if (strcasecmp($bKat->nama_kategori, $produk->brand) === 0) {
                    $selectedKategori['brand'] = (int)$bKat->kategori_id;
                    break;
                }
            }
        }

        $this->view('admin/produk/form', [
            'title' => 'Edit Produk: ' . $produk->nama_parfum,
            'produk' => $produk,
            'varian' => $varianModel->findByProdukId((int)$id),
            'kategoriByJenis' => $kategoriByJenis,
            'selectedKategori' => $selectedKategori,
            'formAction' => APP_URL . '/admin/produk/update/' . $id,
        ]);
    }

    public function update(string $id): void
    {
        Auth::requireAdmin();
        require_once MODEL_PATH . '/Kategori.php';
        require_once MODEL_PATH . '/Produk.php';

        $db = Database::getInstance();
        $kategoriModel = new \App\Models\Kategori();
        $produkModel = new \App\Models\Produk();

        $produkId = (int)$id;
        $nama = trim($_POST['nama_parfum'] ?? '');
        $deskripsi = trim($_POST['deskripsi_aroma'] ?? '');
        $status = $_POST['status'] ?? 'aktif';
        $varianUkuran = $_POST['varian_ukuran'] ?? [];
        $varianHarga = $_POST['varian_harga'] ?? [];
        $varianIds = $_POST['varian_id'] ?? []; // existing variant IDs

        if (empty($nama)) {
            Session::flash('error', 'Nama parfum wajib diisi.');
            $this->redirect('admin/produk/edit/' . $id);
        }

        $catResult = $this->resolveAndValidateCategories($_POST, $kategoriModel);
        if (!$catResult['ok']) {
            Session::flash('error', $catResult['error']);
            $this->redirect('admin/produk/edit/' . $id);
        }

        $brandId = $catResult['brand_id'];
        $brand = $catResult['brand_name'];
        $kategoriIds = $catResult['kategori_ids'];

        // Gambar berupa URL (kosong = pertahankan URL lama)
        $existing = $db->fetch("SELECT gambar FROM produk WHERE produk_id = ?", [$produkId]);
        $gambarInput = trim($_POST['gambar'] ?? '');
        $gambar = $gambarInput !== '' ? $gambarInput : ($existing->gambar ?? null);

        try {
            $db->beginTransaction();

            // Update produk (kategori_id & brand disinkronkan dari kategori brand terpilih)
            $db->execute(
                "UPDATE produk SET kategori_id=?, nama_parfum=?, brand=?, deskripsi_aroma=?, gambar=?, status=? WHERE produk_id=?",
                [$brandId, $nama, $brand, $deskripsi ?: null, $gambar, $status, $produkId]
            );

            // Sinkronisasi relasi multi-kategori produk
            $produkModel->syncKategori($produkId, $kategoriIds);

            // Get existing variant IDs for this product
            $existingVarians = $db->fetchAll("SELECT varian_id FROM varian WHERE produk_id = ?", [$produkId]);
            $existingIds = array_map(fn($v) => $v->varian_id, $existingVarians);
            $submittedIds = array_filter(array_map('intval', $varianIds));

            // Delete removed variants (cascade deletes stok)
            $toDelete = array_diff($existingIds, $submittedIds);
            foreach ($toDelete as $delId) {
                $db->execute("DELETE FROM varian WHERE varian_id = ?", [$delId]);
            }

            // Update existing & add new
            for ($i = 0; $i < count($varianUkuran); $i++) {
                $uk = (int)($varianUkuran[$i] ?? 0);
                $hr = (float)($varianHarga[$i] ?? 0);
                if ($uk <= 0 || $hr <= 0) continue;

                $vid = (int)($varianIds[$i] ?? 0);
                if ($vid > 0 && in_array($vid, $existingIds)) {
                    // Update existing
                    $db->execute("UPDATE varian SET ukuran_ml=?, harga=? WHERE varian_id=?", [$uk, $hr, $vid]);
                } else {
                    // New variant
                    $db->execute("INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES (?, ?, ?)", [$produkId, $uk, $hr]);
                    $newVid = (int) $db->lastInsertId();
                    $db->execute("INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES (?, 0, 5)", [$newVid]);
                }
            }

            $db->commit();
            Session::flash('success', 'Produk berhasil diperbarui.');
        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            Session::flash('error', 'Gagal memperbarui produk: ' . $e->getMessage());
        }

        $this->redirect('admin/produk');
    }

    public function hapus(string $id): void
    {
        Auth::requireAdmin();
        $db = Database::getInstance();
        $produkId = (int)$id;

        try {
            $db->beginTransaction();

            // 1. Cek keberadaan produk
            $produk = $db->fetch("SELECT produk_id, gambar FROM produk WHERE produk_id = ?", [$produkId]);
            if (!$produk) {
                $db->rollBack();
                Session::flash('error', 'Produk tidak ditemukan.');
                $this->redirect('admin/produk');
                return;
            }

            // 2. Cek apakah ada riwayat pesanan yang terkait produk ini
            $orderCheck = $db->fetch(
                "SELECT COUNT(*) as total FROM detail_pesanan dp 
                 JOIN varian v ON dp.varian_id = v.varian_id 
                 WHERE v.produk_id = ?", 
                [$produkId]
            );

            if ($orderCheck && (int)$orderCheck->total > 0) {
                $db->rollBack();
                Session::flash('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi/pesanan (' . $orderCheck->total . ' pesanan terkait). Silakan ubah status produk menjadi "Nonaktif" agar tidak muncul di katalog.');
                $this->redirect('admin/produk');
                return;
            }

            // 3. Hapus relasi yang tidak memiliki ON DELETE CASCADE otomatis
            $db->execute("DELETE FROM testimoni WHERE produk_id = ?", [$produkId]);
            $db->execute("DELETE FROM wishlist WHERE produk_id = ?", [$produkId]);

            // 4. Hapus file gambar fisik jika tersimpan lokal
            if (!empty($produk->gambar) && !str_starts_with($produk->gambar, 'http')) {
                $filePath = BASE_PATH . '/public/' . ltrim($produk->gambar, '/');
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }

            // 5. Hapus produk (varian dan stok terhapus otomatis via CASCADE)
            $db->execute("DELETE FROM produk WHERE produk_id = ?", [$produkId]);

            $db->commit();
            Session::flash('success', 'Produk berhasil dihapus.');
        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            Session::flash('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }

        $this->redirect('admin/produk');
    }
}
