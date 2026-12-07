<?php
namespace App\Models;

use App\Core\Database;

class Pembayaran
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll(
            "SELECT pb.*, ps.pelanggan_id, ps.total_harga, pl.nama as pelanggan_nama
             FROM pembayaran pb
             LEFT JOIN pesanan ps ON pb.pesanan_id = ps.pesanan_id
             LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             ORDER BY pb.pembayaran_id DESC"
        );
    }

    public function findByPesananId(int $pesananId): mixed
    {
        return $this->db->fetch("SELECT * FROM pembayaran WHERE pesanan_id = ?", [$pesananId]);
    }

    public function findByMidtransOrderId(string $orderId): mixed
    {
        return $this->db->fetch("SELECT * FROM pembayaran WHERE midtrans_order_id = ?", [$orderId]);
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO pembayaran (pesanan_id, metode, midtrans_order_id, qr_string, status_bayar, expired_at) VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['pesanan_id'], $data['metode'],
                $data['midtrans_order_id'] ?? null, $data['qr_string'] ?? null,
                $data['status_bayar'] ?? 'pending', $data['expired_at'] ?? null
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status, ?string $tanggalBayar = null): int
    {
        if ($tanggalBayar) {
            return $this->db->execute(
                "UPDATE pembayaran SET status_bayar = ?, tanggal_bayar = ? WHERE pembayaran_id = ?",
                [$status, $tanggalBayar, $id]
            );
        }
        return $this->db->execute(
            "UPDATE pembayaran SET status_bayar = ? WHERE pembayaran_id = ?",
            [$status, $id]
        );
    }

    public function updateQrString(int $id, string $qrString): int
    {
        return $this->db->execute(
            "UPDATE pembayaran SET qr_string = ? WHERE pembayaran_id = ?",
            [$qrString, $id]
        );
    }
}
