<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class CheckoutController extends Controller
{
    // TODO: Ganti dengan API RajaOngkir atau serupa di production
    private function getKurirList(): array
    {
        return [
            ['kode' => 'jne_reg', 'nama' => 'JNE Reguler', 'estimasi' => '3-5 hari', 'ongkir' => 15000, 'cod' => false],
            ['kode' => 'jne_yes', 'nama' => 'JNE YES', 'estimasi' => '1-2 hari', 'ongkir' => 25000, 'cod' => false],
            ['kode' => 'sicepat_reg', 'nama' => 'SiCepat Reguler', 'estimasi' => '2-4 hari', 'ongkir' => 12000, 'cod' => true],
            ['kode' => 'sicepat_best', 'nama' => 'SiCepat BEST', 'estimasi' => '1-2 hari', 'ongkir' => 18000, 'cod' => true],
            ['kode' => 'cod_jabodetabek', 'nama' => 'COD Jabodetabek', 'estimasi' => '1-2 hari', 'ongkir' => 10000, 'cod' => true],
        ];
    }

    /**
     * Helper: ambil cart items dari session + harga dari DB (SAME logic as KeranjangController)
     */
    private function getCartItems(): array
    {
        $keranjang = Session::get('keranjang', []);
        if (empty($keranjang)) return [];
        $db = Database::getInstance();
        $items = [];
        foreach ($keranjang as $varianId => $jumlah) {
            $item = $db->fetch(
                "SELECT v.varian_id, v.produk_id, v.ukuran_ml, v.harga,
                        COALESCE(s.jumlah, 0) as stok_tersedia,
                        p.nama_parfum, p.brand, p.gambar
                 FROM varian v
                 JOIN produk p ON v.produk_id = p.produk_id
                 LEFT JOIN stok s ON v.varian_id = s.varian_id
                 WHERE v.varian_id = ?",
                [$varianId]
            );
            if ($item) {
                $item->jumlah = $jumlah;
                $item->subtotal = $item->harga * $jumlah;
                $items[] = $item;
            }
        }
        return $items;
    }

    public function index(): void
    {
        Auth::requireLogin();

        // 1. Auto-expire old orders & check active pending order
        require_once MODEL_PATH . '/Pesanan.php';
        $pesananModel = new \App\Models\Pesanan();
        $pesananModel->autoExpire(Auth::customerId());
        $pendingOrder = $pesananModel->findPendingByPelangganId(Auth::customerId());

        $items = $this->getCartItems();
        if (empty($items)) {
            Session::flash('error', 'Keranjang kosong. Tambahkan produk terlebih dahulu.');
            $this->redirect('keranjang');
        }

        $subtotal = array_sum(array_map(fn($i) => $i->subtotal, $items));

        // Get pelanggan data for pre-fill
        require_once MODEL_PATH . '/Pelanggan.php';
        $pelangganModel = new \App\Models\Pelanggan();
        $pelanggan = $pelangganModel->findById(Auth::customerId());

        // Get saved checkout data from session (if user went back)
        $savedAlamat = Session::get('checkout_alamat', null);
        $savedKurir = Session::get('checkout_kurir', null);

        // Jika session checkout_alamat kosong, gunakan data tersimpan dari profil pelanggan
        if (empty($savedAlamat) && $pelanggan) {
            $areaId = $pelanggan->biteship_area_id ?? '';
            $areaName = $pelanggan->biteship_area_name ?? '';
            $kota = $pelanggan->kota ?? '';
            $kodePos = $pelanggan->kode_pos ?? '';
            $alamat = $pelanggan->alamat ?? '';
            $noTelepon = $pelanggan->no_telepon ?? '';

            // Jika belum ada data biteship_area_id atau alamat di profil, coba ambil dari pengiriman terakhir
            if (empty($areaId) || empty($alamat)) {
                $db = Database::getInstance();
                $lastPengiriman = $db->fetch(
                    "SELECT p.* 
                     FROM pengiriman p
                     JOIN pesanan pes ON p.pesanan_id = pes.pesanan_id
                     WHERE pes.pelanggan_id = ?
                     ORDER BY p.pengiriman_id DESC LIMIT 1",
                    [Auth::customerId()]
                );
                if ($lastPengiriman) {
                    if (empty($areaId) && !empty($lastPengiriman->destination_area_id)) {
                        $areaId = $lastPengiriman->destination_area_id;
                    }
                    if (empty($kodePos) && !empty($lastPengiriman->destination_postal_code)) {
                        $kodePos = $lastPengiriman->destination_postal_code;
                    }
                    if (empty($alamat) && !empty($lastPengiriman->alamat_tujuan)) {
                        $lines = explode("\n", $lastPengiriman->alamat_tujuan);
                        if (count($lines) >= 3) {
                            if (empty($noTelepon)) $noTelepon = trim($lines[1]);
                            $alamat = trim($lines[2]);
                        } else {
                            $alamat = trim($lastPengiriman->alamat_tujuan);
                        }
                    }

                    // Sinkronkan ke profil pelanggan
                    $pelangganModel->update(Auth::customerId(), [
                        'no_telepon' => $noTelepon,
                        'alamat' => $alamat,
                        'kota' => $kota,
                        'kode_pos' => $kodePos,
                        'biteship_area_id' => $areaId,
                        'biteship_area_name' => $areaName,
                    ]);
                    $pelanggan = $pelangganModel->findById(Auth::customerId());
                }
            }

            if (!empty($alamat) || !empty($areaId) || !empty($noTelepon)) {
                $savedAlamat = [
                    'nama_penerima' => $pelanggan->nama ?? '',
                    'no_telepon' => $noTelepon,
                    'alamat' => $alamat,
                    'kota' => $kota,
                    'kode_pos' => $kodePos,
                    'area_id' => $areaId,
                    'area_name' => $areaName,
                ];
            }
        }

        $this->view('customer/checkout/index', [
            'title' => 'Checkout - Alamat & Pengiriman',
            'items' => $items,
            'subtotal' => $subtotal,
            'pelanggan' => $pelanggan,
            'kurirList' => $this->getKurirList(),
            'savedAlamat' => $savedAlamat,
            'savedKurir' => $savedKurir,
            'pendingOrder' => $pendingOrder,
        ]);
    }

    /**
     * POST AJAX: Validasi kode promo
     * Expects: kode_promo
     * Returns JSON with diskon info
     */
    public function cekPromo(): void
    {
        Auth::requireLogin();
        $kode = strtoupper(trim($_POST['kode_promo'] ?? ''));

        if (empty($kode)) {
            $this->json(['success' => false, 'message' => 'Masukkan kode promo.'], 400);
        }

        require_once MODEL_PATH . '/Promo.php';
        $promoModel = new \App\Models\Promo();
        $promo = $promoModel->findByKode($kode);

        if (!$promo) {
            $this->json(['success' => false, 'message' => 'Kode promo tidak valid atau sudah kedaluwarsa.']);
        }

        // Hitung diskon based on subtotal keranjang
        $items = $this->getCartItems();
        $subtotal = array_sum(array_map(fn($i) => $i->subtotal, $items));

        $diskon = 0;
        if ($promo->jenis_diskon === 'persen') {
            $diskon = $subtotal * ($promo->nilai_diskon / 100);
        } else {
            $diskon = (float) $promo->nilai_diskon;
        }
        // Diskon tidak boleh melebihi subtotal
        $diskon = min($diskon, $subtotal);

        // Simpan promo ke session
        Session::set('checkout_promo_id', $promo->promo_id);
        Session::set('checkout_promo_kode', $promo->kode_promo);
        Session::set('checkout_promo_diskon', $diskon);

        $this->json([
            'success' => true,
            'promo_id' => $promo->promo_id,
            'kode_promo' => $promo->kode_promo,
            'jenis_diskon' => $promo->jenis_diskon,
            'nilai_diskon' => $promo->nilai_diskon,
            'diskon' => $diskon,
            'diskonFormatted' => 'Rp ' . number_format($diskon, 0, ',', '.'),
            'message' => 'Promo berhasil diterapkan!',
        ]);
    }

    /**
     * POST: Simpan data alamat & kurir ke session, redirect ke step pembayaran
     * DOES NOT create pesanan record - that's the next task
     */
    public function simpanAlamat(): void
    {
        Auth::requireLogin();

        $nama_penerima = trim($_POST['nama_penerima'] ?? '');
        $no_telepon = trim($_POST['no_telepon'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $kota = trim($_POST['kota'] ?? '');
        $kode_pos = trim($_POST['kode_pos'] ?? '');
        $destination_area_id = trim($_POST['destination_area_id'] ?? '');
        $destination_area_name = trim($_POST['destination_area_name'] ?? '');
        $courier_code = trim($_POST['courier_code'] ?? '');
        $courier_service_code = trim($_POST['courier_service_code'] ?? '');
        $kurir_name = trim($_POST['kurir_name'] ?? '');
        $kurir_service = trim($_POST['kurir_service'] ?? '');
        $ongkir = (int)($_POST['ongkir'] ?? 0);
        $kurir_etd = trim($_POST['kurir_etd'] ?? '2-3 hari');

        // Validasi
        if (empty($nama_penerima) || empty($no_telepon) || empty($alamat) || empty($kota)) {
            Session::flash('error', 'Semua field alamat wajib diisi.');
            $this->redirect('checkout');
            return;
        }

        // Simpan alamat ke profil pelanggan di database agar otomatis tersimpan untuk order berikutnya
        require_once MODEL_PATH . '/Pelanggan.php';
        $pelangganModel = new \App\Models\Pelanggan();
        $pelangganUpdate = [
            'no_telepon' => $no_telepon,
            'alamat' => $alamat,
            'kota' => $kota,
            'kode_pos' => $kode_pos,
        ];
        if (!empty($destination_area_id)) {
            $pelangganUpdate['biteship_area_id'] = $destination_area_id;
        }
        if (!empty($destination_area_name)) {
            $pelangganUpdate['biteship_area_name'] = $destination_area_name;
        }
        $pelangganModel->update(Auth::customerId(), $pelangganUpdate);

        // Perbarui data pelanggan di session Auth
        $updatedPelanggan = $pelangganModel->findById(Auth::customerId());
        if ($updatedPelanggan) {
            Auth::updateCustomerSession($updatedPelanggan);
        }

        // Jika ada data kurir dinamis dari Biteship
        if (!empty($kurir_name) && $ongkir > 0) {
            $selectedKurir = [
                'kode' => strtolower($courier_code ?: 'jne') . '_' . strtolower($courier_service_code ?: 'reg'),
                'courier_code' => strtolower($courier_code ?: 'jne'),
                'service_code' => strtolower($courier_service_code ?: 'reg'),
                'nama' => $kurir_name . ' - ' . $kurir_service,
                'ongkir' => $ongkir,
                'estimasi' => $kurir_etd,
                'cod' => false
            ];
        } else {
            // Validasi kurir dari opsi list statis fallback
            $kurirList = $this->getKurirList();
            $selectedKurir = null;
            $kurir = $_POST['kurir'] ?? '';
            foreach ($kurirList as $k) {
                if ($k['kode'] === $kurir) {
                    $selectedKurir = $k;
                    break;
                }
            }
        }

        if (!$selectedKurir) {
            Session::flash('error', 'Silakan pilih layanan kurir pengiriman.');
            $this->redirect('checkout');
            return;
        }

        // Simpan ke session
        Session::set('checkout_alamat', [
            'nama_penerima' => $nama_penerima,
            'no_telepon' => $no_telepon,
            'alamat' => $alamat,
            'kota' => $kota,
            'kode_pos' => $kode_pos,
            'area_id' => $destination_area_id,
            'area_name' => $destination_area_name,
        ]);
        Session::set('checkout_kurir', $selectedKurir);

        // Redirect ke step pembayaran
        $this->redirect('checkout/pembayaran');
    }

    /**
     * POST: Batalkan pesanan lama yang menggantung dan kembali ke checkout
     */
    public function batalkanDanLanjut(string $id): void
    {
        Auth::requireLogin();
        $pesananId = (int)$id;

        require_once MODEL_PATH . '/Pesanan.php';
        $pesananModel = new \App\Models\Pesanan();
        $success = $pesananModel->cancelByCustomer($pesananId, Auth::customerId());

        if ($success) {
            Session::flash('success', 'Pesanan lama #' . $pesananId . ' berhasil dibatalkan. Anda dapat melanjutkan pesanan baru.');
        } else {
            Session::flash('error', 'Pesanan tidak ditemukan atau sudah diproses.');
        }

        $this->redirect('checkout');
    }

    /**
     * Placeholder for proses (legacy route)
     */
    public function proses(): void
    {
        $this->redirect('checkout');
    }
}
