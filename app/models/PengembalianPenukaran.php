<?php
namespace App\Models;

use App\Core\Database;

class PengembalianPenukaran
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll(
            "SELECT pp.*, ps.pelanggan_id, pl.nama as pelanggan_nama
             FROM pengembalian_penukaran pp
             LEFT JOIN pesanan ps ON pp.pesanan_id = ps.pesanan_id
             LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             ORDER BY pp.pengembalian_id DESC"
        );
    }

    public function findById(int $id): mixed
    {
        return $this->db->fetch(
            "SELECT pp.*, ps.pelanggan_id, pl.nama as pelanggan_nama, ps.total_harga
             FROM pengembalian_penukaran pp
             LEFT JOIN pesanan ps ON pp.pesanan_id = ps.pesanan_id
             LEFT JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             WHERE pp.pengembalian_id = ?",
            [$id]
        );
    }

    public function findByPesananId(int $pesananId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM pengembalian_penukaran WHERE pesanan_id = ? ORDER BY pengembalian_id DESC",
            [$pesananId]
        );
    }

    public function findByPelangganId(int $pelangganId): array
    {
        return $this->db->fetchAll(
            "SELECT pp.*, ps.total_harga, ps.status_pesanan, ps.tanggal_pesan as tgl_pesanan
             FROM pengembalian_penukaran pp
             JOIN pesanan ps ON pp.pesanan_id = ps.pesanan_id
             WHERE ps.pelanggan_id = ?
             ORDER BY pp.created_at DESC",
            [$pelangganId]
        );
    }

    public function findByPengembalianIdAndPelanggan(int $id, int $pelangganId): mixed
    {
        return $this->db->fetch(
            "SELECT pp.*, ps.total_harga, ps.status_pesanan, ps.tanggal_pesan as tgl_pesanan,
                    pl.nama as pelanggan_nama, pl.email, pl.no_telepon
             FROM pengembalian_penukaran pp
             JOIN pesanan ps ON pp.pesanan_id = ps.pesanan_id
             JOIN pelanggan pl ON ps.pelanggan_id = pl.pelanggan_id
             WHERE pp.pengembalian_id = ? AND ps.pelanggan_id = ?",
            [$id, $pelangganId]
        );
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO pengembalian_penukaran (pesanan_id, alasan, foto_bukti, status) VALUES (?, ?, ?, ?)",
            [
                $data['pesanan_id'],
                $data['alasan'],
                $data['foto_bukti'] ?? null,
                $data['status'] ?? 'diajukan'
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status, ?string $catatanAdmin = null): int
    {
        if ($catatanAdmin !== null) {
            return $this->db->execute(
                "UPDATE pengembalian_penukaran SET status = ?, catatan_admin = ? WHERE pengembalian_id = ?",
                [$status, $catatanAdmin, $id]
            );
        }
        return $this->db->execute(
            "UPDATE pengembalian_penukaran SET status = ? WHERE pengembalian_id = ?",
            [$status, $id]
        );
    }
}
