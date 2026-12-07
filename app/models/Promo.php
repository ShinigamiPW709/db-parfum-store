<?php
namespace App\Models;

use App\Core\Database;

class Promo
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll("SELECT * FROM promo ORDER BY promo_id DESC");
    }

    public function findById(int $id): mixed
    {
        return $this->db->fetch("SELECT * FROM promo WHERE promo_id = ?", [$id]);
    }

    public function findByKode(string $kode): mixed
    {
        return $this->db->fetch(
            "SELECT * FROM promo WHERE kode_promo = ? AND tanggal_berakhir >= CURDATE()",
            [$kode]
        );
    }

    public function findAktif(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM promo WHERE tanggal_berakhir >= CURDATE() ORDER BY tanggal_berakhir ASC"
        );
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO promo (kode_promo, jenis_diskon, nilai_diskon, tanggal_berakhir) VALUES (?, ?, ?, ?)",
            [$data['kode_promo'], $data['jenis_diskon'], $data['nilai_diskon'], $data['tanggal_berakhir']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE promo SET kode_promo = ?, jenis_diskon = ?, nilai_diskon = ?, tanggal_berakhir = ? WHERE promo_id = ?",
            [$data['kode_promo'], $data['jenis_diskon'], $data['nilai_diskon'], $data['tanggal_berakhir'], $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM promo WHERE promo_id = ?", [$id]);
    }
}
