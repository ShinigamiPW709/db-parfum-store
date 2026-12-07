<?php
namespace App\Models;

use App\Core\Database;

class Pelanggan
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll("SELECT * FROM pelanggan ORDER BY pelanggan_id DESC");
    }

    public function findById(int $id): mixed
    {
        return $this->db->fetch("SELECT * FROM pelanggan WHERE pelanggan_id = ?", [$id]);
    }

    public function findByEmail(string $email): mixed
    {
        return $this->db->fetch("SELECT * FROM pelanggan WHERE email = ?", [$email]);
    }

    public function findByGoogleId(string $googleId): mixed
    {
        return $this->db->fetch("SELECT * FROM pelanggan WHERE google_id = ?", [$googleId]);
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO pelanggan (nama, email, google_id, password, no_telepon, foto, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['nama'],
                $data['email'],
                $data['google_id'] ?? null,
                $data['password'] ?? null,
                $data['no_telepon'] ?? null,
                $data['foto'] ?? null,
                $data['alamat'] ?? null
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        $allowed = ['nama', 'email', 'google_id', 'no_telepon', 'alamat', 'kota', 'kode_pos', 'biteship_area_id', 'biteship_area_name', 'foto'];
        $fields = [];
        $params = [];
        foreach ($allowed as $col) {
            if (array_key_exists($col, $data)) {
                $fields[] = "{$col} = ?";
                $params[] = $data[$col];
            }
        }
        if (empty($fields)) {
            return 0;
        }
        $params[] = $id;
        return $this->db->execute(
            "UPDATE pelanggan SET " . implode(', ', $fields) . " WHERE pelanggan_id = ?",
            $params
        );
    }

    public function updatePassword(int $id, string $password): int
    {
        return $this->db->execute(
            "UPDATE pelanggan SET password = ? WHERE pelanggan_id = ?",
            [$password, $id]
        );
    }

    public function updateStatus(int $id, string $status): int
    {
        return $this->db->execute(
            "UPDATE pelanggan SET status = ? WHERE pelanggan_id = ?",
            [$status, $id]
        );
    }
}
