<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class PesananController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        
        require_once MODEL_PATH . '/Pesanan.php';
        $pesananModel = new \App\Models\Pesanan();
        $pesananModel->autoExpire(Auth::customerId());

        $db = Database::getInstance();
        
        $status = $_GET['status'] ?? '';
        $validStatuses = ['menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan'];
        
        if ($status && in_array($status, $validStatuses)) {
            $pesanan = $db->fetchAll(
                "SELECT p.*, pb.metode, pb.status_bayar, pg.status_kirim, pg.kurir
                 FROM pesanan p
                 LEFT JOIN pembayaran pb ON p.pesanan_id = pb.pesanan_id
                 LEFT JOIN pengiriman pg ON p.pesanan_id = pg.pesanan_id
                 WHERE p.pelanggan_id = ? AND p.status_pesanan = ?
                 ORDER BY p.pesanan_id DESC",
                [Auth::customerId(), $status]
            );
        } else {
            $pesanan = $db->fetchAll(
                "SELECT p.*, pb.metode, pb.status_bayar, pg.status_kirim, pg.kurir
                 FROM pesanan p
                 LEFT JOIN pembayaran pb ON p.pesanan_id = pb.pesanan_id
                 LEFT JOIN pengiriman pg ON p.pesanan_id = pg.pesanan_id
                 WHERE p.pelanggan_id = ?
                 ORDER BY p.pesanan_id DESC",
                [Auth::customerId()]
            );
        }

        // Count by status for tabs
        $counts = $db->fetchAll(
            "SELECT status_pesanan, COUNT(*) as total FROM pesanan WHERE pelanggan_id = ? GROUP BY status_pesanan",
            [Auth::customerId()]
        );
        $statusCounts = [];
        $totalAll = 0;
        foreach ($counts as $c) {
            $statusCounts[$c->status_pesanan] = (int)$c->total;
            $totalAll += (int)$c->total;
        }

        // For each pesanan, get first item image for preview
        foreach ($pesanan as &$p) {
            $firstItem = $db->fetch(
                "SELECT dp.jumlah, dp.harga_satuan, v.ukuran_ml, pr.produk_id, pr.nama_parfum, pr.brand, pr.gambar
                 FROM detail_pesanan dp
                 JOIN varian v ON dp.varian_id = v.varian_id
                 JOIN produk pr ON v.produk_id = pr.produk_id
                 WHERE dp.pesanan_id = ? LIMIT 1",
                [$p->pesanan_id]
            );
            $p->first_item = $firstItem;
            $itemCount = $db->fetch("SELECT COUNT(*) as total FROM detail_pesanan WHERE pesanan_id = ?", [$p->pesanan_id]);
            $p->total_items = (int)$itemCount->total;
        }
        unset($p);

        $this->view('customer/pesanan/index', [
            'title' => 'Riwayat Pesanan',
            'pesanan' => $pesanan,
            'statusCounts' => $statusCounts,
            'totalAll' => $totalAll,
            'currentStatus' => $status,
        ]);
    }

    public function detail(string $id): void
    {
        Auth::requireLogin();
        $pesananId = (int)$id;

        require_once MODEL_PATH . '/Pesanan.php';
        $pesananModel = new \App\Models\Pesanan();
        $pesananModel->autoExpire(Auth::customerId());

        $db = Database::getInstance();

        $pesanan = $db->fetch(
            "SELECT p.*, pr.kode_promo
             FROM pesanan p
             LEFT JOIN promo pr ON p.promo_id = pr.promo_id
             WHERE p.pesanan_id = ? AND p.pelanggan_id = ?",
            [$pesananId, Auth::customerId()]
        );

        if (!$pesanan) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pesanan');
            return;
        }

        $pembayaran = $db->fetch("SELECT * FROM pembayaran WHERE pesanan_id = ?", [$pesananId]);
        $pengiriman = $db->fetch("SELECT * FROM pengiriman WHERE pesanan_id = ?", [$pesananId]);

        $detailItems = $db->fetchAll(
            "SELECT dp.*, v.ukuran_ml, p.produk_id, p.nama_parfum, p.brand, p.gambar
             FROM detail_pesanan dp
             JOIN varian v ON dp.varian_id = v.varian_id
             JOIN produk p ON v.produk_id = p.produk_id
             WHERE dp.pesanan_id = ?",
            [$pesananId]
        );

        $subtotal = array_sum(array_map(fn($i) => (float)$i->subtotal, $detailItems));
        $ongkir = $pengiriman ? (float)$pengiriman->ongkir : 0;

        $tracking = null;
        if ($pengiriman && !empty($pengiriman->biteship_order_id)) {
            try {
                $biteship = \App\Services\BiteshipService::getInstance();
                $orderData = $biteship->getOrder($pengiriman->biteship_order_id);
                if (!empty($orderData['id'])) {
                    $tracking = $orderData;
                }
            } catch (\Throwable $e) {
                // Ignore tracking fetch error
            }
        }

        $pengembalian = $db->fetch(
            "SELECT * FROM pengembalian_penukaran WHERE pesanan_id = ? ORDER BY pengembalian_id DESC LIMIT 1",
            [$pesananId]
        );

        $this->view('customer/pesanan/detail', [
            'title' => 'Detail Pesanan #' . $pesananId,
            'pesanan' => $pesanan,
            'pembayaran' => $pembayaran,
            'pengiriman' => $pengiriman,
            'detailItems' => $detailItems,
            'subtotal' => $subtotal,
            'ongkir' => $ongkir,
            'tracking' => $tracking,
            'pengembalian' => $pengembalian,
        ]);
    }

    /**
     * POST: Pelanggan membatalkan pesanan menunggu_pembayaran
     */
    public function batalkan(string $id): void
    {
        Auth::requireLogin();
        $pesananId = (int)$id;

        require_once MODEL_PATH . '/Pesanan.php';
        $pesananModel = new \App\Models\Pesanan();
        $success = $pesananModel->cancelByCustomer($pesananId, Auth::customerId());

        if ($success) {
            Session::flash('success', 'Pesanan #' . $pesananId . ' berhasil dibatalkan.');
        } else {
            Session::flash('error', 'Pesanan tidak dapat dibatalkan atau sudah diproses.');
        }

        $redirectTo = $_POST['redirect_to'] ?? 'pesanan';
        if ($redirectTo === 'detail') {
            $this->redirect('pesanan/detail/' . $pesananId);
        } else {
            $this->redirect('pesanan');
        }
    }
}
