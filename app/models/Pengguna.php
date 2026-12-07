<?php
namespace App\Models;

use App\Core\Database;

class Pengguna
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll("SELECT * FROM pengguna ORDER BY pengguna_id DESC");
    }

    public function findById(int $id): mixed
    {
        return $this->db->fetch("SELECT * FROM pengguna WHERE pengguna_id = ?", [$id]);
    }

    public function findByUsername(string $username): mixed
    {
        return $this->db->fetch("SELECT * FROM pengguna WHERE username = ?", [$username]);
    }

    public function create(array $data): int
    {
        $this->db->execute(
            "INSERT INTO pengguna (nama, username, password, role) VALUES (?, ?, ?, ?)",
            [$data['nama'], $data['username'], $data['password'], $data['role']]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE pengguna SET nama = ?, username = ?, role = ? WHERE pengguna_id = ?",
            [$data['nama'], $data['username'], $data['role'], $id]
        );
    }

    public function updatePassword(int $id, string $password): int
    {
        return $this->db->execute(
            "UPDATE pengguna SET password = ? WHERE pengguna_id = ?",
            [$password, $id]
        );
    }

    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM pengguna WHERE pengguna_id = ?", [$id]);
    }
}
