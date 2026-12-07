<?php
namespace App\Core;

/**
 * Class Setting
 * Mengelola data pengaturan website dari tabel pengaturan_website
 */
class Setting
{
    private static ?array $cache = null;

    /**
     * Ambil semua data pengaturan
     */
    public static function all(): array
    {
        if (self::$cache === null) {
            try {
                $db = Database::getInstance();
                $rows = $db->fetchAll("SELECT `key`, `value` FROM pengaturan_website");
                self::$cache = [];
                if ($rows) {
                    foreach ($rows as $row) {
                        self::$cache[$row->key] = $row->value;
                    }
                }
            } catch (\Throwable $e) {
                self::$cache = [];
            }
        }
        return self::$cache;
    }

    /**
     * Ambil nilai pengaturan berdasarkan key
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $all = self::all();
        $val = $all[$key] ?? null;
        return ($val !== null && $val !== '') ? $val : $default;
    }

    /**
     * Ambil URL aset/gambar (misal logo atau favicon)
     */
    public static function url(string $key, ?string $default = null): ?string
    {
        $val = self::get($key);
        if (empty($val)) {
            return $default;
        }

        if (str_starts_with($val, 'http://') || str_starts_with($val, 'https://')) {
            return $val;
        }

        return APP_URL . '/' . ltrim($val, '/');
    }

    /**
     * Simpan atau perbarui nilai pengaturan
     */
    public static function set(string $key, ?string $value): void
    {
        $db = Database::getInstance();
        $val = $value ?? '';
        $db->execute(
            "INSERT INTO pengaturan_website (`key`, `value`) 
             VALUES (?, ?) 
             ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)",
            [$key, $val]
        );

        if (self::$cache !== null) {
            self::$cache[$key] = $val;
        }
    }

    /**
     * Bersihkan cache static
     */
    public static function refresh(): void
    {
        self::$cache = null;
    }
}
