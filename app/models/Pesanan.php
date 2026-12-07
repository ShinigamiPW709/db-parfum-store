<?php
namespace App\Models;

use App\Core\Database;

class Pesanan
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll(
            "SELECT ps.*, pl.nama as pelanggan_nama, pr.kode_promo
             FROM pesanan ps
             LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             LEFT JOIN promo pr ON ps.promo_id = pr.promo_id
             ORDER BY ps.pesanan_id DESC"
        );
    }

    public function findById(int $id): mixed
    {
        return $this->db->fetch(
            "SELECT ps.*, pl.nama as pelanggan_nama, pl.email as pelanggan_email,
                    pl.no_telepon, pl.alamat as pelanggan_alamat, pr.kode_promo
             FROM pesanan ps
             LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             LEFT JOIN promo pr ON ps.promo_id = pr.promo_id
             WHERE ps.pesanan_id = ?",
            [$id]
        );
    }

    public function findByPelangganId(int $pelangganId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM pesanan WHERE pelanggan_id = ? ORDER BY pesanan_id DESC",
            [$pelangganId]
        );
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO pesanan (pelanggan_id, promo_id, tanggal_pesan, status_pesanan, total_harga) VALUES (?, ?, ?, ?, ?)",
            [
                $data['pelanggan_id'], $data['promo_id'] ?? null,
                $data['tanggal_pesan'], $data['status_pesanan'] ?? 'menunggu_pembayaran',
                $data['total_harga']
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): int
    {
        return $this->db->execute(
            "UPDATE pesanan SET status_pesanan = ? WHERE pesanan_id = ?",
            [$status, $id]
        );
    }

    public function countByStatus(string $status): int
    {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as total FROM pesanan WHERE status_pesanan = ?",
            [$status]
        );
        return (int) $result->total;
    }

    /**
     * Otomatis membatalkan pesanan menunggu_pembayaran yang sudah melewati batas expired_at atau 24 jam
     */
    public function autoExpire(?int $pelangganId = null): int
    {
        $sql = "SELECT p.pesanan_id, pb.pembayaran_id 
                FROM pesanan p
                LEFT JOIN pembayaran pb ON p.pesanan_id = pb.pesanan_id
                WHERE p.status_pesanan = 'menunggu_pembayaran'
                  AND (
                      (pb.expired_at IS NOT NULL AND pb.expired_at < NOW())
                      OR (pb.expired_at IS NULL AND p.tanggal_pesan < DATE_SUB(NOW(), INTERVAL 24 HOUR))
                  )";
        $params = [];
        if ($pelangganId !== null) {
            $sql .= " AND p.pelanggan_id = ?";
            $params[] = $pelangganId;
        }

        $expiredList = $this->db->fetchAll($sql, $params);
        if (empty($expiredList)) {
            return 0;
        }

        $pesananIds = array_map(fn($row) => (int)$row->pesanan_id, $expiredList);
        $placeholders = implode(',', array_fill(0, count($pesananIds), '?'));

        $this->db->execute(
            "UPDATE pesanan SET status_pesanan = 'dibatalkan' WHERE pesanan_id IN ($placeholders)",
            $pesananIds
        );
        $this->db->execute(
            "UPDATE pembayaran SET status_bayar = 'kedaluwarsa' WHERE pesanan_id IN ($placeholders) AND status_bayar = 'pending'",
            $pesananIds
        );

        return count($pesananIds);
    }

    /**
     * Ambil pesanan berstatus 'menunggu_pembayaran' yang masih aktif milik pelanggan
     */
    public function findPendingByPelangganId(int $pelangganId): mixed
    {
        $this->autoExpire($pelangganId);

        return $this->db->fetch(
            "SELECT p.*, pb.metode, pb.status_bayar, pb.expired_at, pb.qr_string,
                    COUNT(dp.detail_id) as total_item
             FROM pesanan p
             LEFT JOIN pembayaran pb ON p.pesanan_id = pb.pesanan_id
             LEFT JOIN detail_pesanan dp ON p.pesanan_id = dp.pesanan_id
             WHERE p.pelanggan_id = ? AND p.status_pesanan = 'menunggu_pembayaran'
             GROUP BY p.pesanan_id
             ORDER BY p.pesanan_id DESC
             LIMIT 1",
            [$pelangganId]
        );
    }

    /**
     * Pelanggan membatalkan pesanan miliknya sendiri yang masih menunggu pembayaran
     */
    public function cancelByCustomer(int $pesananId, int $pelangganId): bool
    {
        $pesanan = $this->db->fetch(
            "SELECT * FROM pesanan WHERE pesanan_id = ? AND pelanggan_id = ? AND status_pesanan = 'menunggu_pembayaran'",
            [$pesananId, $pelangganId]
        );

        if (!$pesanan) {
            return false;
        }

        $this->db->execute(
            "UPDATE pesanan SET status_pesanan = 'dibatalkan' WHERE pesanan_id = ?",
            [$pesananId]
        );
        $this->db->execute(
            "UPDATE pembayaran SET status_bayar = 'gagal' WHERE pesanan_id = ? AND status_bayar = 'pending'",
            [$pesananId]
        );

        return true;
    }
}
