<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class WishlistController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        require_once MODEL_PATH . '/Wishlist.php';
        $wishlistModel = new \App\Models\Wishlist();
        $items = $wishlistModel->findByPelangganId(Auth::customerId());

        // Enrich with variant data (min price, stok status)
        $db = Database::getInstance();
        foreach ($items as &$item) {
            $varianInfo = $db->fetch(
                "SELECT MIN(v.harga) as harga_min, MAX(v.harga) as harga_max,
                        COUNT(v.varian_id) as total_varian,
                        COALESCE(SUM(s.jumlah), 0) as total_stok,
                        MIN(v.varian_id) as first_varian_id
                 FROM varian v LEFT JOIN stok s ON v.varian_id = s.varian_id
                 WHERE v.produk_id = ?",
                [$item->produk_id]
            );
            $item->harga_min = $varianInfo->harga_min;
            $item->harga_max = $varianInfo->harga_max;
            $item->total_stok = $varianInfo->total_stok;
            $item->first_varian_id = $varianInfo->first_varian_id;
        }
        unset($item);

        $this->view('customer/wishlist/index', [
            'title' => 'Wishlist',
            'items' => $items,
            'totalItems' => count($items),
        ]);
    }

    /**
     * POST: Tambah produk ke wishlist (AJAX)
     * Expects: produk_id
     */
    public function tambah(): void
    {
        if (!Auth::checkCustomer()) {
            if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                $this->json(['success' => false, 'require_login' => true, 'redirect' => APP_URL . '/login', 'message' => 'Silakan login terlebih dahulu.'], 401);
                return;
            }
            Auth::requireLogin();
        }
        $produkId = (int)($_POST['produk_id'] ?? 0);

        if ($produkId <= 0) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Produk tidak valid.'], 400);
            }
            $this->redirect('wishlist');
        }

        require_once MODEL_PATH . '/Wishlist.php';
        $wishlistModel = new \App\Models\Wishlist();

        // Cek duplikat
        if ($wishlistModel->exists(Auth::customerId(), $produkId)) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Produk sudah ada di wishlist.']);
            }
            Session::flash('error', 'Produk sudah ada di wishlist.');
            $this->redirect('wishlist');
        }

        $wishlistModel->create([
            'pelanggan_id' => Auth::customerId(),
            'produk_id' => $produkId,
        ]);
        $wishlistCount = $wishlistModel->countByPelangganId(Auth::customerId());

        if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->json([
                'success' => true,
                'message' => 'Ditambahkan ke wishlist.',
                'in_wishlist' => true,
                'wishlistCount' => $wishlistCount
            ]);
            return;
        }
        Session::flash('success', 'Produk ditambahkan ke wishlist.');
        $redirectUrl = $_POST['redirect_to'] ?? ($_SERVER['HTTP_REFERER'] ?? (APP_URL . '/wishlist'));
        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * POST: Hapus dari wishlist (AJAX & Form)
     * Expects: produk_id
     */
    public function hapus(): void
    {
        if (!Auth::checkCustomer()) {
            if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                $this->json(['success' => false, 'require_login' => true, 'redirect' => APP_URL . '/login', 'message' => 'Silakan login terlebih dahulu.'], 401);
                return;
            }
            Auth::requireLogin();
        }
        $produkId = (int)($_POST['produk_id'] ?? 0);

        require_once MODEL_PATH . '/Wishlist.php';
        $wishlistModel = new \App\Models\Wishlist();
        $wishlistModel->deleteByPelangganAndProduk(Auth::customerId(), $produkId);
        $wishlistCount = $wishlistModel->countByPelangganId(Auth::customerId());

        if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->json([
                'success' => true,
                'message' => 'Dihapus dari wishlist.',
                'in_wishlist' => false,
                'wishlistCount' => $wishlistCount
            ]);
            return;
        }
        Session::flash('success', 'Produk dihapus dari wishlist.');
        $redirectUrl = $_POST['redirect_to'] ?? ($_SERVER['HTTP_REFERER'] ?? (APP_URL . '/wishlist'));
        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * POST: Toggle produk di wishlist (AJAX & Form)
     * Expects: produk_id
     */
    public function toggle(): void
    {
        if (!Auth::checkCustomer()) {
            if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                $this->json(['success' => false, 'require_login' => true, 'redirect' => APP_URL . '/login', 'message' => 'Silakan login terlebih dahulu.'], 401);
                return;
            }
            Auth::requireLogin();
        }
        $produkId = (int)($_POST['produk_id'] ?? 0);

        if ($produkId <= 0) {
            if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                $this->json(['success' => false, 'message' => 'Produk tidak valid.'], 400);
            }
            $this->redirect('wishlist');
            return;
        }

        require_once MODEL_PATH . '/Wishlist.php';
        $wishlistModel = new \App\Models\Wishlist();

        $exists = $wishlistModel->exists(Auth::customerId(), $produkId);
        if ($exists) {
            $wishlistModel->deleteByPelangganAndProduk(Auth::customerId(), $produkId);
            $inWishlist = false;
            $msg = 'Produk dihapus dari wishlist.';
        } else {
            $wishlistModel->create([
                'pelanggan_id' => Auth::customerId(),
                'produk_id' => $produkId,
            ]);
            $inWishlist = true;
            $msg = 'Produk ditambahkan ke wishlist.';
        }
        $wishlistCount = $wishlistModel->countByPelangganId(Auth::customerId());

        if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->json([
                'success' => true,
                'message' => $msg,
                'in_wishlist' => $inWishlist,
                'wishlistCount' => $wishlistCount
            ]);
            return;
        }

        Session::flash('success', $msg);
        $redirectUrl = $_POST['redirect_to'] ?? ($_SERVER['HTTP_REFERER'] ?? (APP_URL . '/wishlist'));
        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * POST: Pindahkan item dari wishlist ke keranjang
     * Expects: produk_id (will use the cheapest/first varian)
     */
    public function pindahKeKeranjang(): void
    {
        Auth::requireLogin();
        $produkId = (int)($_POST['produk_id'] ?? 0);

        // Get first available varian with stok > 0
        $db = Database::getInstance();
        $varian = $db->fetch(
            "SELECT v.varian_id FROM varian v
             JOIN stok s ON v.varian_id = s.varian_id AND s.jumlah > 0
             WHERE v.produk_id = ?
             ORDER BY v.ukuran_ml ASC LIMIT 1",
            [$produkId]
        );

        if (!$varian) {
            if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                $this->json(['success' => false, 'message' => 'Semua varian produk ini sedang habis.'], 400);
                return;
            }
            Session::flash('error', 'Semua varian produk ini sedang habis.');
            $this->redirect('wishlist');
            return;
        }

        // Tambah ke keranjang session
        $keranjang = Session::get('keranjang', []);
        $keranjang[$varian->varian_id] = ($keranjang[$varian->varian_id] ?? 0) + 1;
        Session::set('keranjang', $keranjang);

        // Hapus dari wishlist
        require_once MODEL_PATH . '/Wishlist.php';
        $wishlistModel = new \App\Models\Wishlist();
        $wishlistModel->deleteByPelangganAndProduk(Auth::customerId(), $produkId);
        $wishlistCount = $wishlistModel->countByPelangganId(Auth::customerId());
        $cartCount = array_sum($keranjang);

        if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->json([
                'success' => true,
                'message' => 'Produk dipindahkan ke keranjang.',
                'wishlistCount' => $wishlistCount,
                'cartCount' => $cartCount
            ]);
            return;
        }

        Session::flash('success', 'Produk dipindahkan ke keranjang.');
        $this->redirect('wishlist');
    }

    private function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
