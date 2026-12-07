<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;
use App\Services\BiteshipService;

class PengirimanController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $db = Database::getInstance();

        $statusFilter = $_GET['status'] ?? '';
        $where = '';
        $params = [];
        if ($statusFilter && in_array($statusFilter, ['menunggu','dikemas','dikirim','diterima'])) {
            $where = 'WHERE pg.status_kirim = ?';
            $params[] = $statusFilter;
        }

        $pengiriman = $db->fetchAll(
            "SELECT pg.*, ps.pesanan_id, ps.total_harga, ps.status_pesanan, pl.nama as pelanggan_nama,
                    pl.no_telepon as pelanggan_telepon, pb.status_bayar
             FROM pengiriman pg
             LEFT JOIN pesanan ps ON pg.pesanan_id = ps.pesanan_id
             LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             LEFT JOIN pembayaran pb ON ps.pesanan_id = pb.pesanan_id
             {$where}
             ORDER BY pg.pengiriman_id DESC",
            $params
        );

        $this->view('admin/pengiriman/index', [
            'title' => 'Kelola Pengiriman',
            'pengiriman' => $pengiriman,
            'currentStatus' => $statusFilter,
        ]);
    }

    /**
     * POST: Request Pickup via Biteship API
     */
    public function requestPickup(string $id): void
    {
        Auth::requireAdmin();
        $pengirimanId = (int)$id;
        $db = Database::getInstance();

        $pengiriman = $db->fetch(
            "SELECT pg.*, ps.pesanan_id, ps.total_harga, pl.nama as pelanggan_nama, pl.no_telepon as pelanggan_telepon,
                    pb.status_bayar
             FROM pengiriman pg
             JOIN pesanan ps ON pg.pesanan_id = ps.pesanan_id
             JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             JOIN pembayaran pb ON ps.pesanan_id = pb.pesanan_id
             WHERE pg.pengiriman_id = ?",
            [$pengirimanId]
        );

        if (!$pengiriman) {
            Session::flash('error', 'Data pengiriman tidak ditemukan.');
            $this->redirect('admin/pengiriman');
            return;
        }

        if ($pengiriman->status_bayar !== 'berhasil') {
            Session::flash('error', 'Pesanan belum dibayar. Tidak dapat melakukan request pickup kurir.');
            $this->redirect('admin/pengiriman');
            return;
        }

        // Ambil item produk untuk Biteship
        $itemsRaw = $db->fetchAll(
            "SELECT dp.jumlah, dp.harga_satuan, v.ukuran_ml, v.berat_gram, pr.nama_parfum, pr.brand
             FROM detail_pesanan dp
             JOIN varian v ON dp.varian_id = v.varian_id
             JOIN produk pr ON v.produk_id = pr.produk_id
             WHERE dp.pesanan_id = ?",
            [$pengiriman->pesanan_id]
        );

        $biteshipItems = [];
        foreach ($itemsRaw as $it) {
            $biteshipItems[] = [
                'name' => $it->brand . ' ' . $it->nama_parfum . ' (' . $it->ukuran_ml . 'ml)',
                'description' => 'Parfum',
                'value' => (int)$it->harga_satuan,
                'quantity' => (int)$it->jumlah,
                'weight' => (int)($it->berat_gram ?: 200)
            ];
        }

        // Parse penerima
        $lines = explode("\n", str_replace("\r", "", $pengiriman->alamat_tujuan));
        $destName = !empty($lines[0]) ? trim($lines[0]) : $pengiriman->pelanggan_nama;
        $destPhone = !empty($lines[1]) ? trim($lines[1]) : ($pengiriman->pelanggan_telepon ?: '081234567890');
        $destAddress = count($lines) > 2 ? trim(implode(', ', array_slice($lines, 2))) : $pengiriman->alamat_tujuan;
        $postalCode = (int)($pengiriman->destination_postal_code ?: 13910);

        // Kurir
        $courierCompany = strtolower($pengiriman->courier_code ?: 'jne');
        $courierType = strtolower($pengiriman->courier_service ?: 'reg');

        $biteship = BiteshipService::getInstance();
        $res = $biteship->createOrder(
            $destName,
            $destPhone,
            $destAddress,
            $postalCode,
            $courierCompany,
            $courierType,
            $biteshipItems,
            'Pesanan #' . $pengiriman->pesanan_id . ' - Parfum Original'
        );

        if (!empty($res['success']) && !empty($res['id'])) {
            $biteshipOrderId = $res['id'];
            $waybillId = $res['courier']['waybill_id'] ?? ('WYB-' . time());
            $trackingLink = $res['courier']['link'] ?? '';

            try {
                $db->beginTransaction();
                $db->execute(
                    "UPDATE pengiriman 
                     SET biteship_order_id = ?, no_resi = ?, tracking_link = ?, status_kirim = 'dikemas'
                     WHERE pengiriman_id = ?",
                    [$biteshipOrderId, $waybillId, $trackingLink, $pengirimanId]
                );
                $db->execute("UPDATE pesanan SET status_pesanan = 'diproses' WHERE pesanan_id = ?", [$pengiriman->pesanan_id]);
                $db->commit();

                Session::flash('success', "Pickup kurir Biteship berhasil di-request! Resi resmi: {$waybillId}");
            } catch (\Exception $e) {
                $db->rollBack();
                Session::flash('error', 'Gagal update database: ' . $e->getMessage());
            }
        } else {
            $err = $res['error'] ?? ($res['message'] ?? 'Gagal membuat order pengiriman di Biteship');
            Session::flash('error', "Gagal Request Pickup: {$err}");
        }

        $this->redirect('admin/pengiriman');
    }

    /**
     * GET: Cetak Label Pengiriman / Thermal Waybill A6
     */
    public function label(string $id): void
    {
        Auth::requireAdmin();
        $pengirimanId = (int)$id;
        $db = Database::getInstance();

        $pengiriman = $db->fetch(
            "SELECT pg.*, ps.pesanan_id, ps.total_harga, ps.tanggal_pesan, pl.nama as pelanggan_nama,
                    pl.no_telepon as pelanggan_telepon
             FROM pengiriman pg
             JOIN pesanan ps ON pg.pesanan_id = ps.pesanan_id
             JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             WHERE pg.pengiriman_id = ?",
            [$pengirimanId]
        );

        if (!$pengiriman) {
            die("Data pengiriman tidak ditemukan");
        }

        $items = $db->fetchAll(
            "SELECT dp.jumlah, dp.harga_satuan, v.ukuran_ml, pr.nama_parfum, pr.brand
             FROM detail_pesanan dp
             JOIN varian v ON dp.varian_id = v.varian_id
             JOIN produk pr ON v.produk_id = pr.produk_id
             WHERE dp.pesanan_id = ?",
            [$pengiriman->pesanan_id]
        );

        $origin = BiteshipService::getInstance()->getOriginInfo();

        $this->view('admin/pengiriman/label', [
            'pengiriman' => $pengiriman,
            'items' => $items,
            'origin' => $origin,
            'title' => 'Label Pengiriman #' . $pengiriman->pesanan_id
        ]);
    }

    /**
     * GET: Tracking status detail
     */
    public function track(string $id): void
    {
        Auth::requireAdmin();
        $pengirimanId = (int)$id;
        $db = Database::getInstance();

        $pengiriman = $db->fetch(
            "SELECT pg.*, ps.pesanan_id, pl.nama as pelanggan_nama
             FROM pengiriman pg
             JOIN pesanan ps ON pg.pesanan_id = ps.pesanan_id
             JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             WHERE pg.pengiriman_id = ?",
            [$pengirimanId]
        );

        if (!$pengiriman) {
            Session::flash('error', 'Data pengiriman tidak ditemukan.');
            $this->redirect('admin/pengiriman');
            return;
        }

        $trackingData = null;
        if (!empty($pengiriman->biteship_order_id)) {
            $biteship = BiteshipService::getInstance();
            $order = $biteship->getOrder($pengiriman->biteship_order_id);
            if (!empty($order['success']) && !empty($order['order'])) {
                $trackingData = $order['order'];
            }
        }

        $this->view('admin/pengiriman/track', [
            'pengiriman' => $pengiriman,
            'tracking' => $trackingData,
            'title' => 'Lacak Pengiriman #' . $pengiriman->pesanan_id
        ]);
    }

    /**
     * POST: Update manual status pengiriman + no_resi
     */
    public function update(string $id): void
    {
        Auth::requireAdmin();
        $pengirimanId = (int)$id;
        $statusKirim = $_POST['status_kirim'] ?? '';
        $noResi = trim($_POST['no_resi'] ?? '');

        $valid = ['menunggu','dikemas','dikirim','diterima'];
        if (!in_array($statusKirim, $valid)) {
            Session::flash('error', 'Status pengiriman tidak valid.');
            $this->redirect('admin/pengiriman');
            return;
        }

        $db = Database::getInstance();
        $pengiriman = $db->fetch("SELECT * FROM pengiriman WHERE pengiriman_id = ?", [$pengirimanId]);
        if (!$pengiriman) {
            Session::flash('error', 'Data pengiriman tidak ditemukan.');
            $this->redirect('admin/pengiriman');
            return;
        }

        try {
            $db->beginTransaction();

            $db->execute(
                "UPDATE pengiriman SET status_kirim = ?, no_resi = ? WHERE pengiriman_id = ?",
                [$statusKirim, $noResi ?: null, $pengirimanId]
            );

            if ($statusKirim === 'dikirim') {
                $db->execute(
                    "UPDATE pesanan SET status_pesanan = 'dikirim' WHERE pesanan_id = ?",
                    [$pengiriman->pesanan_id]
                );
            } elseif ($statusKirim === 'diterima') {
                $db->execute(
                    "UPDATE pesanan SET status_pesanan = 'selesai' WHERE pesanan_id = ?",
                    [$pengiriman->pesanan_id]
                );
            }

            $db->commit();
            Session::flash('success', 'Status pengiriman diperbarui.');
        } catch (\Exception $e) {
            $db->rollBack();
            Session::flash('error', 'Gagal update: ' . $e->getMessage());
        }

        $this->redirect('admin/pengiriman');
    }
}
