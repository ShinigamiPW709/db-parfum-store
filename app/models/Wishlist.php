<?php
namespace App\Models;

use App\Core\Database;

class Wishlist
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByPelangganId(int $pelangganId): array
    {
        return $this->db->fetchAll(
            "SELECT w.*, p.nama_parfum, p.brand, p.gambar,
                    (SELECT MIN(v.harga) FROM varian v WHERE v.produk_id = p.produk_id) as harga_mulai
             FROM wishlist w
             LEFT JOIN produk p ON w.produk_id = p.produk_id
             WHERE w.pelanggan_id = ?
             ORDER BY w.wishlist_id DESC",
            [$pelangganId]
        );
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO wishlist (pelanggan_id, produk_id) VALUES (?, ?)",
            [$data['pelanggan_id'], $data['produk_id']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM wishlist WHERE wishlist_id = ?", [$id]);
    }

    public function deleteByPelangganAndProduk(int $pelangganId, int $produkId): int
    {
        return $this->db->execute(
            "DELETE FROM wishlist WHERE pelanggan_id = ? AND produk_id = ?",
            [$pelangganId, $produkId]
        );
    }

    public function exists(int $pelangganId, int $produkId): bool
    {
        $result = $this->db->fetch(
            "SELECT wishlist_id FROM wishlist WHERE pelanggan_id = ? AND produk_id = ?",
            [$pelangganId, $produkId]
        );
        return $result !== false;
    }

    public function countByPelangganId(int $pelangganId): int
    {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as total FROM wishlist WHERE pelanggan_id = ?",
            [$pelangganId]
        );
        return $result ? (int) $result->total : 0;
    }
}
