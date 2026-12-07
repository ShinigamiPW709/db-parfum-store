<?php
namespace App\Models;

use App\Core\Database;

class Pengiriman
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll(
            "SELECT pg.*, ps.pelanggan_id, pl.nama as pelanggan_nama
             FROM pengiriman pg
             LEFT JOIN pesanan ps ON pg.pesanan_id = ps.pesanan_id
             LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             ORDER BY pg.pengiriman_id DESC"
        );
    }

    public function findByPesananId(int $pesananId): mixed
    {
        return $this->db->fetch("SELECT * FROM pengiriman WHERE pesanan_id = ?", [$pesananId]);
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO pengiriman (pesanan_id, alamat_tujuan, kurir, ongkir, status_kirim) VALUES (?, ?, ?, ?, ?)",
            [
                $data['pesanan_id'], $data['alamat_tujuan'],
                $data['kurir'], $data['ongkir'],
                $data['status_kirim'] ?? 'menunggu'
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE pengiriman SET kurir = ?, ongkir = ?, status_kirim = ?, no_resi = ? WHERE pengiriman_id = ?",
            [$data['kurir'], $data['ongkir'], $data['status_kirim'], $data['no_resi'] ?? null, $id]
        );
    }

    public function updateStatus(int $id, string $status): int
    {
        return $this->db->execute(
            "UPDATE pengiriman SET status_kirim = ? WHERE pengiriman_id = ?",
            [$status, $id]
        );
    }

    public function updateStatusAndResi(int $id, string $status, ?string $noResi = null): int
    {
        return $this->db->execute(
            "UPDATE pengiriman SET status_kirim = ?, no_resi = ? WHERE pengiriman_id = ?",
            [$status, $noResi, $id]
        );
    }
}
