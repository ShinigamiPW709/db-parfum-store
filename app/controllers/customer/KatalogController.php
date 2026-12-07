<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Auth;

class KatalogController extends Controller
{
    /**
     * Katalog listing with filters and sorting
     * Filters via GET params: brand, gender, kemasan, harga_min, harga_max, sort, cari
     */
    public function index(): void
    {
        $db = Database::getInstance();
        require_once MODEL_PATH . '/Produk.php';
        $produkModel = new \App\Models\Produk();

        // Get filter params
        $filterBrand   = trim($_GET['brand'] ?? '');
        $filterGender  = trim($_GET['gender'] ?? '');
        $filterKemasan = trim($_GET['kemasan'] ?? '');
        $filterKategoriId = (int)($_GET['kategori'] ?? 0);
        $legacyJenis   = trim($_GET['jenis'] ?? '');
        $hargaMin      = (int)($_GET['harga_min'] ?? 0);
        $hargaMax      = (int)($_GET['harga_max'] ?? 0);
        $sort          = $_GET['sort'] ?? 'terbaru';
        $search        = trim($_GET['cari'] ?? ($_GET['q'] ?? ''));

        // Support link lama (?jenis=decant) dan link beranda (?kategori=ID)
        if (empty($filterKemasan) && !empty($legacyJenis)) {
            $filterKemasan = ucfirst(strtolower($legacyJenis));
        }
        $activeKategori = null;
        if ($filterKategoriId > 0) {
            $activeKategori = $db->fetch("SELECT * FROM kategori WHERE kategori_id = ?", [$filterKategoriId]);
            if ($activeKategori) {
                if ($activeKategori->jenis === 'brand' && empty($filterBrand)) {
                    $filterBrand = $activeKategori->nama_kategori;
                } elseif ($activeKategori->jenis === 'gender' && empty($filterGender)) {
                    $filterGender = $activeKategori->nama_kategori;
                } elseif ($activeKategori->jenis === 'kemasan' && empty($filterKemasan)) {
                    $filterKemasan = $activeKategori->nama_kategori;
                }
            }
        }

        // Base query: active products with at least one variant that has stock > 0
        $sql = "SELECT p.*,
                       MIN(v.harga) as harga_min, MAX(v.harga) as harga_max,
                       MIN(v.ukuran_ml) as ukuran_terkecil
                FROM produk p
                INNER JOIN varian v ON p.produk_id = v.produk_id
                INNER JOIN stok s ON v.varian_id = s.varian_id AND s.jumlah > 0
                WHERE p.status = 'aktif'";
        $params = [];

        // Apply filters via produk_kategori
        if (!empty($filterBrand)) {
            $sql .= " AND (
                p.brand = ?
                OR EXISTS (
                    SELECT 1 FROM produk_kategori pk
                    JOIN kategori kb ON pk.kategori_id = kb.kategori_id
                    WHERE pk.produk_id = p.produk_id AND kb.jenis = 'brand' AND kb.nama_kategori = ?
                )
            )";
            $params[] = $filterBrand;
            $params[] = $filterBrand;
        }
        if (!empty($filterGender)) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM produk_kategori pk
                JOIN kategori kg ON pk.kategori_id = kg.kategori_id
                WHERE pk.produk_id = p.produk_id AND kg.jenis = 'gender' AND kg.nama_kategori = ?
            )";
            $params[] = $filterGender;
        }
        if (!empty($filterKemasan)) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM produk_kategori pk
                JOIN kategori kk ON pk.kategori_id = kk.kategori_id
                WHERE pk.produk_id = p.produk_id AND kk.jenis = 'kemasan' AND LOWER(kk.nama_kategori) = LOWER(?)
            )";
            $params[] = $filterKemasan;
        }
        if (!empty($search)) {
            $sql .= " AND (
                p.nama_parfum LIKE ?
                OR p.brand LIKE ?
                OR p.deskripsi_aroma LIKE ?
                OR EXISTS (
                    SELECT 1 FROM produk_kategori pk
                    JOIN kategori ks ON pk.kategori_id = ks.kategori_id
                    WHERE pk.produk_id = p.produk_id AND ks.nama_kategori LIKE ?
                )
            )";
            $keyword = "%{$search}%";
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
        }

        $sql .= " GROUP BY p.produk_id";

        // Price range filter (on the aggregated min price)
        if ($hargaMin > 0) {
            $sql .= " HAVING harga_min >= ?";
            $params[] = $hargaMin;
            if ($hargaMax > 0) {
                $sql .= " AND harga_max <= ?";
                $params[] = $hargaMax;
            }
        } elseif ($hargaMax > 0) {
            $sql .= " HAVING harga_max <= ?";
            $params[] = $hargaMax;
        }

        // Sorting
        switch ($sort) {
            case 'harga_asc':
                $sql .= " ORDER BY harga_min ASC";
                break;
            case 'harga_desc':
                $sql .= " ORDER BY harga_min DESC";
                break;
            case 'nama':
                $sql .= " ORDER BY p.nama_parfum ASC";
                break;
            default: // terbaru
                $sql .= " ORDER BY p.created_at DESC";
                break;
        }

        $produkList = $produkModel->attachKategori($db->fetchAll($sql, $params));

        // Get all brands for filter sidebar (count distinct active products with stock)
        $brands = $db->fetchAll(
            "SELECT p.brand, COUNT(DISTINCT p.produk_id) as total
             FROM produk p
             INNER JOIN varian v ON p.produk_id = v.produk_id
             INNER JOIN stok s ON v.varian_id = s.varian_id AND s.jumlah > 0
             WHERE p.status = 'aktif'
             GROUP BY p.brand ORDER BY p.brand"
        );

        // Get gender categories for filter
        $genders = $db->fetchAll("SELECT * FROM kategori WHERE jenis = 'gender' ORDER BY nama_kategori");

        // Get kemasan categories for filter
        $kemasanList = $db->fetchAll("SELECT * FROM kategori WHERE jenis = 'kemasan' ORDER BY nama_kategori");

        $this->view('customer/katalog/index', [
            'title'          => $activeKategori ? ($activeKategori->nama_kategori . ' - Katalog') : 'Katalog Produk',
            'produkList'     => $produkList,
            'brands'         => $brands,
            'genders'        => $genders,
            'kemasanList'    => $kemasanList,
            'filters'        => [
                'brand'     => $filterBrand,
                'gender'    => $filterGender,
                'kemasan'   => $filterKemasan,
                'harga_min' => $hargaMin,
                'harga_max' => $hargaMax,
                'sort'      => $sort,
                'cari'      => $search,
            ],
            'totalProduk'    => count($produkList),
            'activeKategori' => $activeKategori,
        ]);
    }

    /**
     * Filter by kategori (brand/gender/kemasan)
     */
    public function kategori(string $id): void
    {
        $db = Database::getInstance();
        require_once MODEL_PATH . '/Produk.php';
        $produkModel = new \App\Models\Produk();

        $kategori = $db->fetch("SELECT * FROM kategori WHERE kategori_id = ?", [(int)$id]);
        if (!$kategori) {
            $this->redirect('katalog');
        }

        $produkList = $db->fetchAll(
            "SELECT p.*,
                    MIN(v.harga) as harga_min, MAX(v.harga) as harga_max, MIN(v.ukuran_ml) as ukuran_terkecil
             FROM produk p
             INNER JOIN produk_kategori pk ON p.produk_id = pk.produk_id
             INNER JOIN varian v ON p.produk_id = v.produk_id
             INNER JOIN stok s ON v.varian_id = s.varian_id AND s.jumlah > 0
             WHERE p.status = 'aktif' AND pk.kategori_id = ?
             GROUP BY p.produk_id
             ORDER BY p.created_at DESC",
            [(int)$id]
        );
        $produkList = $produkModel->attachKategori($produkList);

        $brands = $db->fetchAll(
            "SELECT p.brand, COUNT(DISTINCT p.produk_id) as total FROM produk p
             INNER JOIN varian v ON p.produk_id = v.produk_id
             INNER JOIN stok s ON v.varian_id = s.varian_id AND s.jumlah > 0
             WHERE p.status = 'aktif' GROUP BY p.brand ORDER BY p.brand"
        );
        $genders = $db->fetchAll("SELECT * FROM kategori WHERE jenis = 'gender' ORDER BY nama_kategori");
        $kemasanList = $db->fetchAll("SELECT * FROM kategori WHERE jenis = 'kemasan' ORDER BY nama_kategori");

        $filters = ['brand' => '', 'gender' => '', 'kemasan' => '', 'harga_min' => 0, 'harga_max' => 0, 'sort' => 'terbaru', 'cari' => ''];
        if (in_array($kategori->jenis, ['brand', 'gender', 'kemasan'], true)) {
            $filters[$kategori->jenis] = $kategori->nama_kategori;
        }

        $this->view('customer/katalog/index', [
            'title'          => $kategori->nama_kategori . ' - Katalog',
            'produkList'     => $produkList,
            'brands'         => $brands,
            'genders'        => $genders,
            'kemasanList'    => $kemasanList,
            'filters'        => $filters,
            'totalProduk'    => count($produkList),
            'activeKategori' => $kategori,
        ]);
    }

    /**
     * Product detail page
     */
    public function detail(string $id): void
    {
        $db = Database::getInstance();
        require_once MODEL_PATH . '/Produk.php';
        $produkModel = new \App\Models\Produk();

        // Get active product
        $produk = $db->fetch(
            "SELECT p.*
             FROM produk p
             WHERE p.produk_id = ? AND p.status = 'aktif'",
            [(int)$id]
        );

        if (!$produk) {
            $this->redirect('katalog');
        }

        $produk->kategori_list = $produkModel->getKategoriByProdukId((int)$produk->produk_id);
        $produk->nama_kategori = !empty($produk->kategori_list)
            ? implode(', ', array_map(fn($k) => $k->nama_kategori, $produk->kategori_list))
            : null;

        // Get all variants with stock info (show all, mark out-of-stock)
        $varian = $db->fetchAll(
            "SELECT v.*, COALESCE(s.jumlah, 0) as stok_jumlah
             FROM varian v
             LEFT JOIN stok s ON v.varian_id = s.varian_id
             WHERE v.produk_id = ?
             ORDER BY v.ukuran_ml ASC",
            [(int)$id]
        );

        // Get testimoni for this product
        $testimoni = $db->fetchAll(
            "SELECT t.*, pl.nama as pelanggan_nama
             FROM testimoni t
             JOIN pelanggan pl ON t.pelanggan_id = pl.pelanggan_id
             WHERE t.produk_id = ?
             ORDER BY t.created_at DESC
             LIMIT 10",
            [(int)$id]
        );

        // Calculate average rating
        $ratingInfo = $db->fetch(
            "SELECT AVG(rating) as avg_rating, COUNT(*) as total_review
             FROM testimoni WHERE produk_id = ?",
            [(int)$id]
        );

        // Related products (same brand or shared category in produk_kategori, max 4)
        $related = $db->fetchAll(
            "SELECT p.*, MIN(v.harga) as harga_min, MIN(v.ukuran_ml) as ukuran_terkecil
             FROM produk p
             INNER JOIN varian v ON p.produk_id = v.produk_id
             INNER JOIN stok s ON v.varian_id = s.varian_id AND s.jumlah > 0
             WHERE p.status = 'aktif' AND p.produk_id != ?
               AND (
                   p.brand = ?
                   OR EXISTS (
                       SELECT 1 FROM produk_kategori pk1
                       INNER JOIN produk_kategori pk2 ON pk1.kategori_id = pk2.kategori_id
                       WHERE pk1.produk_id = p.produk_id AND pk2.produk_id = ?
                   )
               )
             GROUP BY p.produk_id
             ORDER BY RAND()
             LIMIT 4",
            [(int)$id, $produk->brand, (int)$id]
        );

        // Check if product is in customer's wishlist
        $inWishlist = false;
        if (Auth::checkCustomer()) {
            require_once MODEL_PATH . '/Wishlist.php';
            $wishlistModel = new \App\Models\Wishlist();
            $inWishlist = $wishlistModel->exists(Auth::customerId(), (int)$id);
        }

        $this->view('customer/katalog/detail', [
            'title'       => $produk->nama_parfum . ' - ' . $produk->brand,
            'produk'      => $produk,
            'varian'      => $varian,
            'testimoni'   => $testimoni,
            'avgRating'   => round((float)($ratingInfo->avg_rating ?? 0), 1),
            'totalReview' => (int)($ratingInfo->total_review ?? 0),
            'related'     => $related,
            'inWishlist'  => $inWishlist,
        ]);
    }

    /**
     * Search (redirect to catalog with search param)
     */
    public function cari(): void
    {
        $keyword = trim($_GET['q'] ?? ($_GET['cari'] ?? ''));
        if (empty($keyword)) {
            $this->redirect('katalog');
        }
        $this->redirect('katalog?cari=' . urlencode($keyword));
    }

    /**
     * Live search suggestions API endpoint (JSON)
     */
    public function suggest(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $keyword = trim($_GET['q'] ?? ($_GET['cari'] ?? ''));

        if (mb_strlen($keyword) < 2) {
            echo json_encode(['status' => 'success', 'data' => []]);
            exit;
        }

        $db = Database::getInstance();
        require_once MODEL_PATH . '/Produk.php';
        $produkModel = new \App\Models\Produk();

        $searchTerm = "%{$keyword}%";
        $prefixTerm = "{$keyword}%";
        $sql = "SELECT p.produk_id, p.nama_parfum, p.brand, p.gambar,
                       MIN(v.harga) as harga_min
                FROM produk p
                INNER JOIN varian v ON p.produk_id = v.produk_id
                INNER JOIN stok s ON v.varian_id = s.varian_id AND s.jumlah > 0
                WHERE p.status = 'aktif'
                  AND (
                      p.nama_parfum LIKE ?
                      OR p.brand LIKE ?
                      OR p.deskripsi_aroma LIKE ?
                      OR EXISTS (
                          SELECT 1 FROM produk_kategori pk
                          JOIN kategori k ON pk.kategori_id = k.kategori_id
                          WHERE pk.produk_id = p.produk_id AND k.nama_kategori LIKE ?
                      )
                  )
                GROUP BY p.produk_id
                ORDER BY 
                  CASE 
                    WHEN p.nama_parfum LIKE ? THEN 1
                    WHEN p.brand LIKE ? THEN 2
                    ELSE 3
                  END,
                  p.nama_parfum ASC
                LIMIT 6";

        $products = $produkModel->attachKategori($db->fetchAll($sql, [
            $searchTerm, $searchTerm, $searchTerm, $searchTerm,
            $prefixTerm, $prefixTerm
        ]));

        $formatted = array_map(function ($p) {
            $nonBrand = array_values(array_filter(
                $p->kategori_list ?? [],
                fn($k) => $k->jenis !== 'brand'
            ));
            $katLabel = !empty($nonBrand)
                ? implode(' · ', array_map(fn($k) => $k->nama_kategori, $nonBrand))
                : ($p->nama_kategori ?? 'Parfum');

            return [
                'id' => (int)$p->produk_id,
                'nama' => $p->nama_parfum,
                'brand' => $p->brand,
                'gambar' => $p->gambar,
                'kategori' => $katLabel,
                'harga_min' => (int)$p->harga_min,
                'harga_formatted' => 'Rp ' . number_format((float)$p->harga_min, 0, ',', '.'),
                'url' => APP_URL . '/katalog/detail/' . $p->produk_id,
            ];
        }, $products);

        echo json_encode(['status' => 'success', 'data' => $formatted]);
        exit;
    }
}
