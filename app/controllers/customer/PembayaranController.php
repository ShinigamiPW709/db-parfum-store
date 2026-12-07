<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class PembayaranController extends Controller
{
    /**
     * Helper: ambil cart items dari session + harga dari DB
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

    /**
     * GET: Halaman pilih metode pembayaran (Step 3 checkout)
     * Requires: checkout_alamat and checkout_kurir in session
     */
    public function index(): void
    {
        Auth::requireLogin();

        // Pastikan step sebelumnya sudah diisi
        $alamat = Session::get('checkout_alamat');
        $kurir = Session::get('checkout_kurir');
        if (!$alamat || !$kurir) {
            Session::flash('error', 'Silakan isi alamat dan pilih kurir terlebih dahulu.');
            $this->redirect('checkout');
            return;
        }

        $items = $this->getCartItems();
        if (empty($items)) {
            Session::flash('error', 'Keranjang kosong.');
            $this->redirect('keranjang');
            return;
        }

        $subtotal = array_sum(array_map(fn($i) => $i->subtotal, $items));
        $ongkir = (float)($kurir['ongkir'] ?? 0);
        $promoDiskon = (float) Session::get('checkout_promo_diskon', 0);
        $promoKode = Session::get('checkout_promo_kode', '');
        $total = $subtotal + $ongkir - $promoDiskon;
        if ($total < 0) $total = 0;

        // Determine if COD is available based on selected kurir
        $codAvailable = (bool)($kurir['cod'] ?? false);

        $this->view('customer/checkout/pembayaran', [
            'title' => 'Pilih Metode Pembayaran',
            'items' => $items,
            'subtotal' => $subtotal,
            'ongkir' => $ongkir,
            'promoDiskon' => $promoDiskon,
            'promoKode' => $promoKode,
            'total' => $total,
            'alamat' => $alamat,
            'kurir' => $kurir,
            'codAvailable' => $codAvailable,
        ]);
    }

    /**
     * POST: Proses pembayaran - buat pesanan + charge Midtrans (untuk QRIS)
     * Expects POST: metode_bayar ('qris', 'transfer', 'e_wallet', 'cod')
     *
     * ALL METHODS: Create pesanan + detail_pesanan + pengiriman in ONE transaction.
     * QRIS ONLY: Also call Midtrans Core API to generate QR code.
     * OTHER METHODS: Simply record pembayaran dengan 'pending' status.
     *
     * STOCK is NOT reduced here - only after payment confirmed 'berhasil'.
     */
    public function bayar(): void
    {
        Auth::requireLogin();

        $metodeBayar = $_POST['metode_bayar'] ?? '';
        $validMetode = ['qris', 'transfer', 'e_wallet', 'cod'];
        if (!in_array($metodeBayar, $validMetode)) {
            Session::flash('error', 'Metode pembayaran tidak valid.');
            $this->redirect('checkout/pembayaran');
            return;
        }

        $alamat = Session::get('checkout_alamat');
        $kurir = Session::get('checkout_kurir');
        if (!$alamat || !$kurir) {
            Session::flash('error', 'Data checkout tidak lengkap.');
            $this->redirect('checkout');
            return;
        }

        // COD check
        if ($metodeBayar === 'cod' && empty($kurir['cod'])) {
            Session::flash('error', 'COD tidak tersedia untuk kurir yang dipilih.');
            $this->redirect('checkout/pembayaran');
            return;
        }

        $items = $this->getCartItems();
        if (empty($items)) {
            Session::flash('error', 'Keranjang kosong.');
            $this->redirect('keranjang');
            return;
        }

        $subtotal = array_sum(array_map(fn($i) => $i->subtotal, $items));
        $ongkir = (float)($kurir['ongkir'] ?? 0);
        $promoDiskon = (float) Session::get('checkout_promo_diskon', 0);
        $promoId = Session::get('checkout_promo_id', null);
        $total = $subtotal + $ongkir - $promoDiskon;
        // Batalkan pesanan menggantung sebelumnya agar tidak ada duplikasi pesanan belum dibayar
        require_once MODEL_PATH . '/Pesanan.php';
        $pesananModel = new \App\Models\Pesanan();
        $pesananModel->autoExpire(Auth::customerId());
        $oldPending = $pesananModel->findPendingByPelangganId(Auth::customerId());
        if ($oldPending) {
            $pesananModel->cancelByCustomer((int)$oldPending->pesanan_id, Auth::customerId());
        }

        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            // 1. VALIDASI STOK setiap varian
            $stokErrors = [];
            foreach ($items as $item) {
                $stokRow = $db->fetch(
                    "SELECT jumlah FROM stok WHERE varian_id = ? FOR UPDATE",
                    [$item->varian_id]
                );
                $stokTersedia = $stokRow ? (int)$stokRow->jumlah : 0;
                if ($stokTersedia < $item->jumlah) {
                    $stokErrors[] = "{$item->brand} {$item->nama_parfum} ({$item->ukuran_ml}ml): tersedia {$stokTersedia}, diminta {$item->jumlah}";
                }
            }
            if (!empty($stokErrors)) {
                $db->rollBack();
                $msg = "Stok tidak mencukupi:\n" . implode("\n", $stokErrors);
                Session::flash('error', $msg);
                $this->redirect('keranjang');
                return;
            }

            // 2. Buat pesanan
            $db->execute(
                "INSERT INTO pesanan (pelanggan_id, promo_id, tanggal_pesan, status_pesanan, total_harga) VALUES (?, ?, NOW(), 'menunggu_pembayaran', ?)",
                [Auth::customerId(), $promoId, $total]
            );
            $pesananId = (int) $db->lastInsertId();

            // 3. Buat detail_pesanan
            foreach ($items as $item) {
                $db->execute(
                    "INSERT INTO detail_pesanan (pesanan_id, varian_id, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)",
                    [$pesananId, $item->varian_id, $item->jumlah, $item->harga, $item->subtotal]
                );
            }

            // 4. Buat pengiriman
            $alamatLengkap = $alamat['nama_penerima'] . "\n"
                . $alamat['no_telepon'] . "\n"
                . $alamat['alamat'] . "\n"
                . $alamat['kota']
                . (!empty($alamat['kode_pos']) ? ' ' . $alamat['kode_pos'] : '');

            // Hitung berat total gram
            $totalBerat = 0;
            foreach ($items as $item) {
                $totalBerat += ((int)($item->berat_gram ?? 150)) * (int)$item->jumlah;
            }

            $db->execute(
                "INSERT INTO pengiriman (pesanan_id, alamat_tujuan, kurir, ongkir, status_kirim, courier_code, courier_service, destination_area_id, destination_postal_code, berat_total_gram) VALUES (?, ?, ?, ?, 'menunggu', ?, ?, ?, ?, ?)",
                [
                    $pesananId,
                    $alamatLengkap,
                    $kurir['nama'],
                    $ongkir,
                    $kurir['courier_code'] ?? 'jne',
                    $kurir['service_code'] ?? 'reg',
                    $alamat['area_id'] ?? null,
                    $alamat['kode_pos'] ?? null,
                    $totalBerat
                ]
            );

            // 5. Buat pembayaran record
            $midtransOrderId = null;
            $qrString = null;
            $expiredAt = null;

            if ($metodeBayar === 'qris') {
                // Load Midtrans config
                require_once BASE_PATH . '/app/config/midtrans.php';

                $midtransOrderId = generateMidtransOrderId($pesananId);

                $params = [
                    'payment_type' => 'qris',
                    'transaction_details' => [
                        'order_id' => $midtransOrderId,
                        'gross_amount' => (int) $total,
                    ],
                    'customer_details' => [
                        'first_name' => Auth::customer()->nama,
                        'email' => Auth::customer()->email,
                    ],
                ];

                try {
                    $chargeResponse = \Midtrans\CoreApi::charge($params);
                } catch (\Exception $e) {
                    $db->rollBack();
                    Session::flash('error', 'Gagal menghubungi payment gateway: ' . $e->getMessage());
                    $this->redirect('checkout/pembayaran');
                    return;
                }

                // Ambil QR code URL dari response
                // Midtrans QRIS response has 'actions' array with type 'generate-qr-code'
                if (isset($chargeResponse->actions)) {
                    foreach ($chargeResponse->actions as $action) {
                        if ($action->name === 'generate-qr-code') {
                            $qrString = $action->url;
                            break;
                        }
                    }
                }
                // Fallback: some responses use qr_string directly
                if (!$qrString && isset($chargeResponse->qr_string)) {
                    $qrString = $chargeResponse->qr_string;
                }

                // Expiry from response
                if (isset($chargeResponse->expiry_time)) {
                    $expiredAt = $chargeResponse->expiry_time;
                } else {
                    // Default: 15 minutes from now
                    $expiredAt = date('Y-m-d H:i:s', strtotime('+15 minutes'));
                }
            }

            $db->execute(
                "INSERT INTO pembayaran (pesanan_id, metode, midtrans_order_id, qr_string, status_bayar, expired_at) VALUES (?, ?, ?, ?, 'pending', ?)",
                [$pesananId, $metodeBayar, $midtransOrderId, $qrString, $expiredAt]
            );

            $db->commit();

            // Bersihkan session keranjang & checkout data
            Session::remove('keranjang');
            Session::remove('checkout_alamat');
            Session::remove('checkout_kurir');
            Session::remove('checkout_promo_id');
            Session::remove('checkout_promo_kode');
            Session::remove('checkout_promo_diskon');

            // Redirect ke halaman konfirmasi
            $this->redirect('pembayaran/konfirmasi/' . $pesananId);

        } catch (\Exception $e) {
            $db->rollBack();
            Session::flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
            $this->redirect('checkout/pembayaran');
        }
    }

    /**
     * GET: Halaman konfirmasi pembayaran (tampilkan QR untuk QRIS, instruksi untuk lainnya)
     */
    public function konfirmasi(int $id): void
    {
        Auth::requireLogin();

        require_once MODEL_PATH . '/Pesanan.php';
        require_once MODEL_PATH . '/Pembayaran.php';
        require_once MODEL_PATH . '/Pengiriman.php';

        $pesananModel = new \App\Models\Pesanan();
        $pembayaranModel = new \App\Models\Pembayaran();
        $pengirimanModel = new \App\Models\Pengiriman();

        $pesanan = $pesananModel->findById($id);
        if (!$pesanan || $pesanan->pelanggan_id != Auth::customerId()) {
            Session::flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('pesanan');
            return;
        }

        $pembayaran = $pembayaranModel->findByPesananId($id);
        $pengiriman = $pengirimanModel->findByPesananId($id);

        // Get detail items
        $db = Database::getInstance();
        $detailItems = $db->fetchAll(
            "SELECT dp.*, v.ukuran_ml, p.nama_parfum, p.brand, p.gambar
             FROM detail_pesanan dp
             JOIN varian v ON dp.varian_id = v.varian_id
             JOIN produk p ON v.produk_id = p.produk_id
             WHERE dp.pesanan_id = ?",
            [$id]
        );

        $this->view('customer/pembayaran/konfirmasi', [
            'title' => 'Konfirmasi Pembayaran',
            'pesanan' => $pesanan,
            'pembayaran' => $pembayaran,
            'pengiriman' => $pengiriman,
            'detailItems' => $detailItems,
        ]);
    }

    /**
     * POST AJAX: Cek status pembayaran via Midtrans Transaction Status API
     * Used for manual check button on confirmation page (since localhost has no webhook)
     * Expects: pesanan_id
     */
    public function cekStatus(): void
    {
        Auth::requireLogin();

        $pesananId = (int)($_POST['pesanan_id'] ?? 0);

        require_once MODEL_PATH . '/Pembayaran.php';
        require_once MODEL_PATH . '/Pesanan.php';
        $pembayaranModel = new \App\Models\Pembayaran();
        $pesananModel = new \App\Models\Pesanan();

        $pembayaran = $pembayaranModel->findByPesananId($pesananId);
        if (!$pembayaran || empty($pembayaran->midtrans_order_id)) {
            $this->json(['success' => false, 'message' => 'Data pembayaran tidak ditemukan atau bukan QRIS.']);
            return;
        }

        // Verify ownership
        $pesanan = $pesananModel->findById($pesananId);
        if (!$pesanan || $pesanan->pelanggan_id != Auth::customerId()) {
            $this->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
            return;
        }

        // Load Midtrans config and check status
        require_once BASE_PATH . '/app/config/midtrans.php';

        try {
            $status = \Midtrans\Transaction::status($pembayaran->midtrans_order_id);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Gagal mengecek status: ' . $e->getMessage()]);
            return;
        }

        // Process status update
        $result = $this->processPaymentStatus($status, $pembayaran, $pesanan);

        $this->json([
            'success' => true,
            'transaction_status' => $status->transaction_status ?? 'unknown',
            'status_bayar' => $result['status_bayar'],
            'status_pesanan' => $result['status_pesanan'],
            'message' => $result['message'],
        ]);
    }

    /**
     * Process payment status from Midtrans response
     * Used by both cekStatus (manual) and webhook
     * Returns array with status_bayar, status_pesanan, message
     *
     * STOK dikurangi HANYA ketika status menjadi 'berhasil' (settlement)
     */
    public static function processPaymentStatus(object $status, object $pembayaran, object $pesanan): array
    {
        $db = Database::getInstance();
        $transactionStatus = $status->transaction_status ?? '';
        $fraudStatus = $status->fraud_status ?? 'accept';

        require_once MODEL_PATH . '/Pembayaran.php';
        require_once MODEL_PATH . '/Pesanan.php';

        $pembayaranModel = new \App\Models\Pembayaran();
        $pesananModel = new \App\Models\Pesanan();

        $result = ['status_bayar' => $pembayaran->status_bayar, 'status_pesanan' => $pesanan->status_pesanan, 'message' => ''];

        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
            // Pembayaran berhasil
            if ($pembayaran->status_bayar !== 'berhasil') {
                $pembayaranModel->updateStatus($pembayaran->pembayaran_id, 'berhasil', date('Y-m-d H:i:s'));
                $pesananModel->updateStatus($pesanan->pesanan_id, 'diproses');

                // KURANGI STOK sekarang (setelah pembayaran berhasil)
                $detailItems = $db->fetchAll(
                    "SELECT varian_id, jumlah FROM detail_pesanan WHERE pesanan_id = ?",
                    [$pesanan->pesanan_id]
                );
                foreach ($detailItems as $di) {
                    $db->execute(
                        "UPDATE stok SET jumlah = jumlah - ? WHERE varian_id = ? AND jumlah >= ?",
                        [$di->jumlah, $di->varian_id, $di->jumlah]
                    );
                }

                $result['status_bayar'] = 'berhasil';
                $result['status_pesanan'] = 'diproses';
                $result['message'] = 'Pembayaran berhasil! Pesanan sedang diproses.';
            } else {
                $result['message'] = 'Pembayaran sudah diverifikasi sebelumnya.';
            }
        } elseif ($transactionStatus === 'pending') {
            $result['message'] = 'Pembayaran masih menunggu. Silakan scan QR code untuk membayar.';
        } elseif (in_array($transactionStatus, ['deny', 'cancel'])) {
            $pembayaranModel->updateStatus($pembayaran->pembayaran_id, 'gagal');
            $pesananModel->updateStatus($pesanan->pesanan_id, 'dibatalkan');
            $result['status_bayar'] = 'gagal';
            $result['status_pesanan'] = 'dibatalkan';
            $result['message'] = 'Pembayaran ditolak atau dibatalkan.';
        } elseif ($transactionStatus === 'expire') {
            $pembayaranModel->updateStatus($pembayaran->pembayaran_id, 'kedaluwarsa');
            $pesananModel->updateStatus($pesanan->pesanan_id, 'dibatalkan');
            $result['status_bayar'] = 'kedaluwarsa';
            $result['status_pesanan'] = 'dibatalkan';
            $result['message'] = 'Pembayaran kedaluwarsa. Silakan buat pesanan baru.';
        } else {
            $result['message'] = 'Status transaksi: ' . $transactionStatus;
        }

        return $result;
    }

    private function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
