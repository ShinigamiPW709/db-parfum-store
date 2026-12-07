<?php
namespace App\Models;

use App\Core\Database;

class Varian
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByProdukId(int $produkId): array
    {
        return $this->db->fetchAll(
            "SELECT v.*, s.jumlah as stok_jumlah, s.batas_minimum
             FROM varian v
             LEFT JOIN stok s ON v.varian_id = s.varian_id
             WHERE v.produk_id = ?
             ORDER BY v.ukuran_ml ASC",
            [$produkId]
        );
    }

    public function findById(int $id): mixed
    {
        return $this->db->fetch("SELECT * FROM varian WHERE varian_id = ?", [$id]);
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO varian (produk_id, ukuran_ml, harga) VALUES (?, ?, ?)",
            [$data['produk_id'], $data['ukuran_ml'], $data['harga']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE varian SET ukuran_ml = ?, harga = ? WHERE varian_id = ?",
            [$data['ukuran_ml'], $data['harga'], $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM varian WHERE varian_id = ?", [$id]);
    }
}
