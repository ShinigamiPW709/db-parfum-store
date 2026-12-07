<?php
namespace App\Models;

use App\Core\Database;

class Stok
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByVarianId(int $varianId): mixed
    {
        return $this->db->fetch("SELECT * FROM stok WHERE varian_id = ?", [$varianId]);
    }

    public function updateStok(int $varianId, int $jumlah): int
    {
        return $this->db->execute(
            "UPDATE stok SET jumlah = ? WHERE varian_id = ?",
            [$jumlah, $varianId]
        );
    }

    public function kurangiStok(int $varianId, int $jumlah): int
    {
        return $this->db->execute(
            "UPDATE stok SET jumlah = jumlah - ? WHERE varian_id = ? AND jumlah >= ?",
            [$jumlah, $varianId, $jumlah]
        );
    }

    public function tambahStok(int $varianId, int $jumlah): int
    {
        return $this->db->execute(
            "UPDATE stok SET jumlah = jumlah + ? WHERE varian_id = ?",
            [$jumlah, $varianId]
        );
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO stok (varian_id, jumlah, batas_minimum) VALUES (?, ?, ?)",
            [$data['varian_id'], $data['jumlah'] ?? 0, $data['batas_minimum'] ?? 5]
        );
        return (int) $this->db->lastInsertId();
    }

    public function findStokRendah(): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, v.ukuran_ml, v.produk_id, p.nama_parfum, p.brand
             FROM stok s
             JOIN varian v ON s.varian_id = v.varian_id
             JOIN produk p ON v.produk_id = p.produk_id
             WHERE s.jumlah <= s.batas_minimum
             ORDER BY s.jumlah ASC"
        );
    }
}
