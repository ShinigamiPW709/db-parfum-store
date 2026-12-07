<?php
namespace App\Models;

use App\Core\Database;

class DetailPesanan
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByPesananId(int $pesananId): array
    {
        return $this->db->fetchAll(
            "SELECT dp.*, p.nama_parfum, p.brand, v.ukuran_ml
             FROM detail_pesanan dp
             LEFT JOIN varian v ON dp.varian_id = v.varian_id
             LEFT JOIN produk p ON v.produk_id = p.produk_id
             WHERE dp.pesanan_id = ?",
            [$pesananId]
        );
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO detail_pesanan (pesanan_id, varian_id, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)",
            [
                $data['pesanan_id'], $data['varian_id'],
                $data['jumlah'], $data['harga_satuan'], $data['subtotal']
            ]
        );
        return (int) $this->db->lastInsertId();
    }
}
