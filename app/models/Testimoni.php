<?php
namespace App\Models;

use App\Core\Database;

class Testimoni
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll(
            "SELECT t.*, pl.nama as pelanggan_nama, p.nama_parfum, p.brand
             FROM testimoni t
             LEFT JOIN pelanggan pl ON t.pelanggan_id = pl.pelanggan_id
             LEFT JOIN produk p ON t.produk_id = p.produk_id
             ORDER BY t.testimoni_id DESC"
        );
    }

    public function findByProdukId(int $produkId): array
    {
        return $this->db->fetchAll(
            "SELECT t.*, pl.nama as pelanggan_nama
             FROM testimoni t
             LEFT JOIN pelanggan pl ON t.pelanggan_id = pl.pelanggan_id
             WHERE t.produk_id = ?
             ORDER BY t.testimoni_id DESC",
            [$produkId]
        );
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO testimoni (pelanggan_id, produk_id, isi_testimoni, rating) VALUES (?, ?, ?, ?)",
            [$data['pelanggan_id'], $data['produk_id'], $data['isi_testimoni'], $data['rating']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM testimoni WHERE testimoni_id = ?", [$id]);
    }

    public function averageRatingByProduk(int $produkId): float
    {
        $result = $this->db->fetch(
            "SELECT AVG(rating) as avg_rating FROM testimoni WHERE produk_id = ?",
            [$produkId]
        );
        return round((float) ($result->avg_rating ?? 0), 1);
    }
}
