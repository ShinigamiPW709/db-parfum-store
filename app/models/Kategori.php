<?php
namespace App\Models;

use App\Core\Database;

class Kategori
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM kategori ORDER BY FIELD(jenis, 'brand', 'gender', 'kemasan'), nama_kategori ASC"
        );
    }

    public function findAllWithCount(): array
    {
        return $this->db->fetchAll(
            "SELECT k.*, COUNT(DISTINCT pk.produk_id) as total_produk
             FROM kategori k
             LEFT JOIN produk_kategori pk ON k.kategori_id = pk.kategori_id
             GROUP BY k.kategori_id, k.nama_kategori, k.jenis
             ORDER BY FIELD(k.jenis, 'brand', 'gender', 'kemasan'), k.nama_kategori ASC"
        );
    }

    public function findAllGroupedByJenis(): array
    {
        $grouped = [
            'brand' => [],
            'gender' => [],
            'kemasan' => [],
        ];
        foreach ($this->findAll() as $kat) {
            $grouped[$kat->jenis][] = $kat;
        }
        return $grouped;
    }

    public function findById(int $id): mixed
    {
        return $this->db->fetch("SELECT * FROM kategori WHERE kategori_id = ?", [$id]);
    }

    public function findByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn($v) => $v > 0)));
        if (empty($ids)) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        return $this->db->fetchAll(
            "SELECT * FROM kategori WHERE kategori_id IN ({$placeholders}) ORDER BY FIELD(jenis, 'brand', 'gender', 'kemasan'), nama_kategori ASC",
            $ids
        );
    }

    public function findByJenis(string $jenis): array
    {
        return $this->db->fetchAll("SELECT * FROM kategori WHERE jenis = ? ORDER BY nama_kategori ASC", [$jenis]);
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO kategori (nama_kategori, jenis) VALUES (?, ?)",
            [$data['nama_kategori'], $data['jenis']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE kategori SET nama_kategori = ?, jenis = ? WHERE kategori_id = ?",
            [$data['nama_kategori'], $data['jenis'], $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM kategori WHERE kategori_id = ?", [$id]);
    }
}
