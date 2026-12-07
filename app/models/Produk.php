<?php
namespace App\Models;

use App\Core\Database;

class Produk
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getKategoriByProdukId(int $produkId): array
    {
        return $this->db->fetchAll(
            "SELECT k.kategori_id, k.nama_kategori, k.jenis
             FROM produk_kategori pk
             JOIN kategori k ON pk.kategori_id = k.kategori_id
             WHERE pk.produk_id = ?
             ORDER BY FIELD(k.jenis, 'brand', 'gender', 'kemasan'), k.nama_kategori ASC",
            [$produkId]
        );
    }

    public function getKategoriMapForProdukIds(array $produkIds): array
    {
        $produkIds = array_values(array_unique(array_filter(array_map('intval', $produkIds), fn($v) => $v > 0)));
        if (empty($produkIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($produkIds), '?'));
        $rows = $this->db->fetchAll(
            "SELECT pk.produk_id, k.kategori_id, k.nama_kategori, k.jenis
             FROM produk_kategori pk
             JOIN kategori k ON pk.kategori_id = k.kategori_id
             WHERE pk.produk_id IN ({$placeholders})
             ORDER BY FIELD(k.jenis, 'brand', 'gender', 'kemasan'), k.nama_kategori ASC",
            $produkIds
        );

        $map = [];
        foreach ($rows as $row) {
            $pid = (int)$row->produk_id;
            $map[$pid][] = (object)[
                'kategori_id' => (int)$row->kategori_id,
                'nama_kategori' => $row->nama_kategori,
                'jenis' => $row->jenis,
            ];
        }
        return $map;
    }

    public function attachKategori(array $produkList): array
    {
        if (empty($produkList)) {
            return $produkList;
        }

        $ids = array_map(fn($p) => (int)$p->produk_id, $produkList);
        $map = $this->getKategoriMapForProdukIds($ids);

        foreach ($produkList as $p) {
            $list = $map[(int)$p->produk_id] ?? [];
            $p->kategori_list = $list;
            if (!empty($list)) {
                $p->nama_kategori = implode(', ', array_map(fn($k) => $k->nama_kategori, $list));
            } elseif (!isset($p->nama_kategori)) {
                $p->nama_kategori = null;
            }
        }
        return $produkList;
    }

    public function syncKategori(int $produkId, array $kategoriIds): void
    {
        $kategoriIds = array_values(array_unique(array_filter(array_map('intval', $kategoriIds), fn($v) => $v > 0)));
        $this->db->execute("DELETE FROM produk_kategori WHERE produk_id = ?", [$produkId]);
        foreach ($kategoriIds as $katId) {
            $this->db->execute(
                "INSERT INTO produk_kategori (produk_id, kategori_id) VALUES (?, ?)",
                [$produkId, $katId]
            );
        }
    }

    public function findAll(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT p.*
             FROM produk p
             ORDER BY p.produk_id DESC"
        );
        return $this->attachKategori($rows);
    }

    public function findById(int $id): mixed
    {
        $produk = $this->db->fetch(
            "SELECT p.*
             FROM produk p
             WHERE p.produk_id = ?",
            [$id]
        );
        if (!$produk) {
            return false;
        }
        $list = $this->getKategoriByProdukId((int)$produk->produk_id);
        $produk->kategori_list = $list;
        $produk->nama_kategori = !empty($list)
            ? implode(', ', array_map(fn($k) => $k->nama_kategori, $list))
            : null;
        return $produk;
    }

    public function findByKategori(int $kategoriId): array
    {
        $rows = $this->db->fetchAll(
            "SELECT p.*
             FROM produk p
             INNER JOIN produk_kategori pk ON p.produk_id = pk.produk_id
             WHERE pk.kategori_id = ? AND p.status = 'aktif'
             ORDER BY p.produk_id DESC",
            [$kategoriId]
        );
        return $this->attachKategori($rows);
    }

    public function findByBrand(string $brand): array
    {
        $rows = $this->db->fetchAll(
            "SELECT * FROM produk WHERE brand = ? AND status = 'aktif' ORDER BY produk_id DESC",
            [$brand]
        );
        return $this->attachKategori($rows);
    }

    public function findAktif(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT p.*
             FROM produk p
             WHERE p.status = 'aktif'
             ORDER BY p.produk_id DESC"
        );
        return $this->attachKategori($rows);
    }

    public function search(string $keyword): array
    {
        $keyword = "%{$keyword}%";
        $rows = $this->db->fetchAll(
            "SELECT p.*
             FROM produk p
             WHERE (
                p.nama_parfum LIKE ?
                OR p.brand LIKE ?
                OR p.deskripsi_aroma LIKE ?
                OR EXISTS (
                    SELECT 1 FROM produk_kategori pk
                    JOIN kategori k ON pk.kategori_id = k.kategori_id
                    WHERE pk.produk_id = p.produk_id AND k.nama_kategori LIKE ?
                )
             )
               AND p.status = 'aktif'
             ORDER BY p.produk_id DESC",
            [$keyword, $keyword, $keyword, $keyword]
        );
        return $this->attachKategori($rows);
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO produk (kategori_id, pengguna_id, nama_parfum, brand, deskripsi_aroma, gambar, status) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['kategori_id'], $data['pengguna_id'], $data['nama_parfum'],
                $data['brand'], $data['deskripsi_aroma'] ?? null,
                $data['gambar'] ?? null, $data['status'] ?? 'aktif'
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE produk SET kategori_id = ?, nama_parfum = ?, brand = ?, deskripsi_aroma = ?, gambar = ?, status = ? WHERE produk_id = ?",
            [
                $data['kategori_id'], $data['nama_parfum'], $data['brand'],
                $data['deskripsi_aroma'] ?? null, $data['gambar'] ?? null,
                $data['status'] ?? 'aktif', $id
            ]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM produk WHERE produk_id = ?", [$id]);
    }

    public function countAll(): int
    {
        $result = $this->db->fetch("SELECT COUNT(*) as total FROM produk");
        return (int) $result->total;
    }
}
