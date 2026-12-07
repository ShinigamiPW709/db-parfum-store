<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class KeranjangController extends Controller
{
    /**
     * Helper: ambil data keranjang dari session, enrich dengan data DB
     * Returns array of cart items with full product+varian+stok info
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
            } else {
                // Varian sudah dihapus, hapus dari session
                unset($keranjang[$varianId]);
                Session::set('keranjang', $keranjang);
            }
        }
        return $items;
    }

    /**
     * Helper: hitung total items di keranjang
     */
    private function getCartCount(): int
    {
        $keranjang = Session::get('keranjang', []);
        return array_sum($keranjang);
    }

    public function index(): void
    {
        $items = $this->getCartItems();
        $subtotal = array_sum(array_map(fn($i) => $i->subtotal, $items));
        $totalItems = array_sum(array_map(fn($i) => $i->jumlah, $items));

        $this->view('customer/keranjang/index', [
            'title' => 'Keranjang Belanja',
            'items' => $items,
            'subtotal' => $subtotal,
            'totalItems' => $totalItems,
        ]);
    }

    /**
     * POST: Tambah item ke keranjang (supports AJAX)
     * Expects: varian_id, jumlah (default 1)
     */
    public function tambah(): void
    {
        $varianId = (int)($_POST['varian_id'] ?? 0);
        $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));

        if ($varianId <= 0) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Varian tidak valid.'], 400);
            }
            Session::flash('error', 'Varian tidak valid.');
            $this->redirect('keranjang');
        }

        // Cek stok
        $db = Database::getInstance();
        $stok = $db->fetch(
            "SELECT s.jumlah as stok_tersedia FROM stok s WHERE s.varian_id = ?",
            [$varianId]
        );
        if (!$stok || $stok->stok_tersedia <= 0) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Stok habis.'], 400);
            }
            Session::flash('error', 'Maaf, stok varian ini habis.');
            $this->redirect('keranjang');
        }

        $keranjang = Session::get('keranjang', []);
        $currentQty = $keranjang[$varianId] ?? 0;
        $newQty = $currentQty + $jumlah;

        // Jangan melebihi stok
        if ($newQty > $stok->stok_tersedia) {
            $newQty = $stok->stok_tersedia;
        }

        $keranjang[$varianId] = $newQty;
        Session::set('keranjang', $keranjang);

        if ($this->isAjax()) {
            $this->json([
                'success' => true,
                'message' => 'Produk ditambahkan ke keranjang.',
                'cartCount' => array_sum($keranjang),
            ]);
        }

        Session::flash('success', 'Produk ditambahkan ke keranjang.');
        $this->redirect('keranjang');
    }

    /**
     * POST: Update jumlah item (AJAX)
     * Expects: varian_id, jumlah
     */
    public function update(): void
    {
        $varianId = (int)($_POST['varian_id'] ?? 0);
        $jumlah = (int)($_POST['jumlah'] ?? 0);

        $keranjang = Session::get('keranjang', []);

        if ($jumlah <= 0 || $varianId <= 0) {
            // Hapus item
            unset($keranjang[$varianId]);
            Session::set('keranjang', $keranjang);

            if ($this->isAjax()) {
                $items = $this->getCartItems();
                $subtotal = array_sum(array_map(fn($i) => $i->subtotal, $items));
                $this->json([
                    'success' => true,
                    'message' => 'Item dihapus dari keranjang.',
                    'cartCount' => array_sum($keranjang),
                    'subtotal' => $subtotal,
                    'subtotalFormatted' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
                ]);
            }
            $this->redirect('keranjang');
        }

        // Cek stok
        $db = Database::getInstance();
        $stok = $db->fetch("SELECT jumlah as stok_tersedia FROM stok WHERE varian_id = ?", [$varianId]);
        if ($stok && $jumlah > $stok->stok_tersedia) {
            $jumlah = $stok->stok_tersedia;
        }

        $keranjang[$varianId] = $jumlah;
        Session::set('keranjang', $keranjang);

        // Get updated data
        $items = $this->getCartItems();
        $subtotal = array_sum(array_map(fn($i) => $i->subtotal, $items));
        $item = null;
        foreach ($items as $i) {
            if ($i->varian_id == $varianId) { $item = $i; break; }
        }

        if ($this->isAjax()) {
            $this->json([
                'success' => true,
                'cartCount' => array_sum($keranjang),
                'itemSubtotal' => $item ? $item->subtotal : 0,
                'itemSubtotalFormatted' => $item ? 'Rp ' . number_format($item->subtotal, 0, ',', '.') : 'Rp 0',
                'subtotal' => $subtotal,
                'subtotalFormatted' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
                'totalItems' => array_sum($keranjang),
            ]);
        }
        $this->redirect('keranjang');
    }

    /**
     * POST: Hapus satu item (AJAX)
     * Expects: varian_id
     */
    public function hapus(): void
    {
        $varianId = (int)($_POST['varian_id'] ?? 0);
        $keranjang = Session::get('keranjang', []);
        unset($keranjang[$varianId]);
        Session::set('keranjang', $keranjang);

        if ($this->isAjax()) {
            $items = $this->getCartItems();
            $subtotal = array_sum(array_map(fn($i) => $i->subtotal, $items));
            $this->json([
                'success' => true,
                'message' => 'Item dihapus.',
                'cartCount' => array_sum($keranjang),
                'subtotal' => $subtotal,
                'subtotalFormatted' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
                'totalItems' => array_sum($keranjang),
                'isEmpty' => empty($keranjang),
            ]);
        }
        Session::flash('success', 'Item dihapus dari keranjang.');
        $this->redirect('keranjang');
    }

    /**
     * POST: Kosongkan seluruh keranjang (AJAX)
     */
    public function kosongkan(): void
    {
        Session::remove('keranjang');
        if ($this->isAjax()) {
            $this->json(['success' => true, 'message' => 'Keranjang dikosongkan.', 'cartCount' => 0]);
        }
        Session::flash('success', 'Keranjang dikosongkan.');
        $this->redirect('keranjang');
    }

    /**
     * GET: Ambil jumlah item keranjang & wishlist terkini untuk navbar (AJAX)
     */
    public function navCounts(): void
    {
        $keranjang = Session::get('keranjang', []);
        $cartCount = is_array($keranjang) ? array_sum($keranjang) : 0;

        $wishlistCount = 0;
        if (Auth::checkCustomer()) {
            require_once MODEL_PATH . '/Wishlist.php';
            $wishlistModel = new \App\Models\Wishlist();
            $wishlistCount = $wishlistModel->countByPelangganId(Auth::customerId());
        }

        $this->json([
            'success' => true,
            'cartCount' => $cartCount,
            'wishlistCount' => $wishlistCount,
        ]);
    }

    private function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
