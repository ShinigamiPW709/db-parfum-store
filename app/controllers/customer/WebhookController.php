<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Database;
use App\Config\Env;

/**
 * Webhook Controller untuk menerima notifikasi dari Midtrans.
 * Endpoint: POST /webhook/midtrans
 *
 * Saat di localhost XAMPP, endpoint ini tidak bisa diakses Midtrans.
 * Pelanggan menggunakan tombol "Cek Status" di halaman konfirmasi.
 * Begitu deploy ke hosting publik, set Notification URL di Dashboard Midtrans
 * ke https://domain.com/parfum-store/public/webhook/midtrans
 * dan webhook ini akan otomatis memproses notifikasi.
 */
class WebhookController extends Controller
{
    public function midtrans(): void
    {
        // Webhook tidak memerlukan auth customer - dipanggil oleh server Midtrans
        // Ambil raw JSON body
        $rawBody = file_get_contents('php://input');
        $notification = json_decode($rawBody);

        if (!$notification || empty($notification->order_id)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid notification']);
            exit;
        }

        // Load Midtrans config for server key
        require_once BASE_PATH . '/app/config/midtrans.php';

        // Verifikasi signature key
        // signature_key = SHA512(order_id + status_code + gross_amount + ServerKey)
        $serverKey = Env::get('MIDTRANS_SERVER_KEY', '');
        $orderId = $notification->order_id;
        $statusCode = $notification->status_code;
        $grossAmount = $notification->gross_amount;

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (!isset($notification->signature_key) || $notification->signature_key !== $expectedSignature) {
            // Log attempt for debugging
            error_log("Midtrans webhook: invalid signature for order {$orderId}");
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Invalid signature']);
            exit;
        }

        // Cari pembayaran berdasarkan midtrans_order_id
        require_once MODEL_PATH . '/Pembayaran.php';
        require_once MODEL_PATH . '/Pesanan.php';

        $pembayaranModel = new \App\Models\Pembayaran();
        $pesananModel = new \App\Models\Pesanan();

        $pembayaran = $pembayaranModel->findByMidtransOrderId($orderId);
        if (!$pembayaran) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Order not found']);
            exit;
        }

        $pesanan = $pesananModel->findById($pembayaran->pesanan_id);
        if (!$pesanan) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Pesanan not found']);
            exit;
        }

        // Gunakan processPaymentStatus() yang sama dengan PembayaranController
        // untuk konsistensi logic
        $result = PembayaranController::processPaymentStatus($notification, $pembayaran, $pesanan);

        http_response_code(200);
        echo json_encode([
            'status' => 'ok',
            'message' => $result['message'],
        ]);
        exit;
    }

    /**
     * Webhook Biteship untuk update status otomatis
     * Endpoint: POST /webhook/biteship
     */
    public function biteship(): void
    {
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!$payload || empty($payload['order_id'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid Biteship payload']);
            exit;
        }

        $biteshipOrderId = $payload['order_id'];
        $status = strtolower($payload['status'] ?? '');
        $waybillId = $payload['courier']['waybill_id'] ?? null;

        $db = Database::getInstance();
        $pengiriman = $db->fetch("SELECT * FROM pengiriman WHERE biteship_order_id = ?", [$biteshipOrderId]);

        if (!$pengiriman) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Pengiriman not found for Biteship order ID']);
            exit;
        }

        // Map Biteship status to internal status_kirim
        $newStatusKirim = null;
        if (in_array($status, ['allocated', 'picking_up'])) {
            $newStatusKirim = 'dikemas';
        } elseif (in_array($status, ['picked', 'dropping_off', 'on_process', 'in_transit'])) {
            $newStatusKirim = 'dikirim';
        } elseif ($status === 'delivered') {
            $newStatusKirim = 'diterima';
        }

        try {
            $db->beginTransaction();

            if ($newStatusKirim) {
                if ($waybillId) {
                    $db->execute(
                        "UPDATE pengiriman SET status_kirim = ?, no_resi = ? WHERE pengiriman_id = ?",
                        [$newStatusKirim, $waybillId, $pengiriman->pengiriman_id]
                    );
                } else {
                    $db->execute(
                        "UPDATE pengiriman SET status_kirim = ? WHERE pengiriman_id = ?",
                        [$newStatusKirim, $pengiriman->pengiriman_id]
                    );
                }

                if ($newStatusKirim === 'dikirim') {
                    $db->execute("UPDATE pesanan SET status_pesanan = 'dikirim' WHERE pesanan_id = ?", [$pengiriman->pesanan_id]);
                } elseif ($newStatusKirim === 'diterima') {
                    $db->execute("UPDATE pesanan SET status_pesanan = 'selesai' WHERE pesanan_id = ?", [$pengiriman->pesanan_id]);
                }
            }

            $db->commit();

            http_response_code(200);
            echo json_encode(['status' => 'ok', 'message' => 'Shipment status updated successfully']);
            exit;
        } catch (\Throwable $e) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit;
        }
    }
}
