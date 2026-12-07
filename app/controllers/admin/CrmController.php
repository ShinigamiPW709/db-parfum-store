<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;

class CrmController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $db = Database::getInstance();

        $pelangganCrm = $db->fetchAll(
            "SELECT pl.pelanggan_id, pl.nama, pl.email, pl.no_telepon, pl.status, pl.created_at,
                    COUNT(DISTINCT p.pesanan_id) as total_pesanan,
                    COALESCE(SUM(CASE WHEN p.status_pesanan = 'selesai' THEN p.total_harga ELSE 0 END), 0) as total_belanja,
                    MAX(p.tanggal_pesan) as terakhir_belanja,
                    COUNT(DISTINCT t.testimoni_id) as jumlah_testimoni
             FROM pelanggan pl
             LEFT JOIN pesanan p ON pl.pelanggan_id = p.pelanggan_id
             LEFT JOIN testimoni t ON pl.pelanggan_id = t.pelanggan_id
             GROUP BY pl.pelanggan_id
             ORDER BY total_belanja DESC"
        );

        $totalPelanggan = count($pelangganCrm);
        $pelangganAktif = 0;
        $totalRevenue = 0;

        foreach ($pelangganCrm as $pl) {
            if ($pl->total_pesanan > 0) {
                $pelangganAktif++;
            }
            $totalRevenue += $pl->total_belanja;
        }

        $rowSelesai = $db->fetch("SELECT COUNT(pesanan_id) as cnt FROM pesanan WHERE status_pesanan = 'selesai'");
        $cntSelesai = $rowSelesai ? (int)$rowSelesai->cnt : 0;
        $avgOrderValue = $cntSelesai > 0 ? ($totalRevenue / $cntSelesai) : 0;

        $stats = (object)[
            'total_pelanggan' => $totalPelanggan,
            'pelanggan_aktif' => $pelangganAktif,
            'total_revenue' => $totalRevenue,
            'avg_order_value' => $avgOrderValue
        ];

        $this->view('admin/crm/index', [
            'pelangganCrm' => $pelangganCrm,
            'stats' => $stats,
            'title' => 'CRM - Profil Pelanggan'
        ]);
    }

    public function detailPelanggan(string $id): void
    {
        Auth::requireAdmin();
        $db = Database::getInstance();

        $pelanggan = $db->fetch("SELECT * FROM pelanggan WHERE pelanggan_id = ?", [$id]);

        if (!$pelanggan) {
            $this->redirect('admin/crm');
            return;
        }

        // Pesanan + pembayaran
        $pesananList = $db->fetchAll(
            "SELECT p.*, pb.metode, pb.status_bayar
             FROM pesanan p
             LEFT JOIN pembayaran pb ON p.pesanan_id = pb.pesanan_id
             WHERE p.pelanggan_id = ?
             ORDER BY p.tanggal_pesan DESC",
            [$id]
        );

        // Testimoni
        $testimoniList = $db->fetchAll(
            "SELECT t.*, pr.nama_parfum
             FROM testimoni t
             JOIN produk pr ON t.produk_id = pr.produk_id
             WHERE t.pelanggan_id = ?
             ORDER BY t.created_at DESC",
            [$id]
        );

        // Aggregate
        $totalPesanan = count($pesananList);
        $totalBelanja = 0;
        foreach ($pesananList as $p) {
            if ($p->status_pesanan === 'selesai') {
                $totalBelanja += $p->total_harga;
            }
        }

        $totalRating = 0;
        $testimoniCount = count($testimoniList);
        foreach ($testimoniList as $t) {
            $totalRating += $t->rating;
        }
        $avgRating = $testimoniCount > 0 ? ($totalRating / $testimoniCount) : 0;

        $aggregate = (object)[
            'total_pesanan' => $totalPesanan,
            'total_belanja' => $totalBelanja,
            'avg_rating' => $avgRating
        ];

        // Timeline
        $timeline = [];
        foreach ($pesananList as $p) {
            $timeline[] = (object)[
                'type' => 'pesanan',
                'date' => $p->tanggal_pesan,
                'title' => 'Pesanan #' . $p->pesanan_id,
                'description' => 'Status: ' . ucfirst(str_replace('_', ' ', $p->status_pesanan)) . ' - Total: Rp ' . number_format($p->total_harga, 0, ',', '.')
            ];
        }
        foreach ($testimoniList as $t) {
            $timeline[] = (object)[
                'type' => 'testimoni',
                'date' => $t->created_at,
                'title' => 'Review ' . $t->nama_parfum,
                'description' => 'Rating: ' . $t->rating . ' bintang'
            ];
        }

        usort($timeline, function($a, $b) {
            return strtotime($b->date) - strtotime($a->date);
        });

        $this->view('admin/crm/detail', [
            'pelanggan' => $pelanggan,
            'pesananList' => $pesananList,
            'testimoniList' => $testimoniList,
            'aggregate' => $aggregate,
            'timeline' => $timeline,
            'title' => 'Detail Pelanggan - ' . $pelanggan->nama
        ]);
    }
}
