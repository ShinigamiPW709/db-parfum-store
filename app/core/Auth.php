<?php
namespace App\Core;

/**
 * Authentication Helper
 * Mengelola autentikasi TERPISAH untuk Pelanggan dan Admin (Pengguna)
 */
class Auth
{
    // ============================
    // CUSTOMER (Pelanggan) AUTH
    // ============================

    public static function loginCustomer(object $pelanggan): void
    {
        Session::set('customer_id', $pelanggan->pelanggan_id);
        Session::set('customer_nama', $pelanggan->nama);
        Session::set('customer_email', $pelanggan->email);
        Session::set('customer_foto', $pelanggan->foto ?? null);
        Session::set('is_customer_logged_in', true);
    }

    public static function updateCustomerSession(object $pelanggan): void
    {
        Session::set('customer_nama', $pelanggan->nama);
        Session::set('customer_email', $pelanggan->email);
        Session::set('customer_foto', $pelanggan->foto ?? null);
    }

    public static function logoutCustomer(): void
    {
        Session::remove('customer_id');
        Session::remove('customer_nama');
        Session::remove('customer_email');
        Session::remove('customer_foto');
        Session::remove('is_customer_logged_in');
        Session::remove('keranjang');
        Session::remove('checkout_alamat');
        Session::remove('checkout_kurir');
        Session::remove('checkout_promo_id');
        Session::remove('checkout_promo_kode');
        Session::remove('checkout_promo_diskon');
        Session::remove('google_oauth_state');
    }

    public static function checkCustomer(): bool
    {
        return Session::get('is_customer_logged_in', false) === true;
    }

    public static function customer(): ?object
    {
        if (!self::checkCustomer()) return null;
        return (object) [
            'pelanggan_id' => Session::get('customer_id'),
            'nama'         => Session::get('customer_nama'),
            'email'        => Session::get('customer_email'),
            'foto'         => Session::get('customer_foto'),
        ];
    }

    public static function customerId(): ?int
    {
        return Session::get('customer_id');
    }

    /**
     * Guard: redirect ke login jika pelanggan belum login
     */
    public static function requireLogin(): void
    {
        if (!self::checkCustomer()) {
            Session::flash('error', 'Silakan login terlebih dahulu.');
            header('Location: ' . APP_URL . '/login');
            exit;
        }
    }

    // ============================
    // ADMIN (Pengguna) AUTH
    // ============================

    public static function loginAdmin(object $pengguna): void
    {
        Session::set('admin_id', $pengguna->pengguna_id);
        Session::set('admin_nama', $pengguna->nama);
        Session::set('admin_username', $pengguna->username);
        Session::set('admin_role', $pengguna->role);
        Session::set('is_admin_logged_in', true);
    }

    public static function logoutAdmin(): void
    {
        Session::remove('admin_id');
        Session::remove('admin_nama');
        Session::remove('admin_username');
        Session::remove('admin_role');
        Session::remove('is_admin_logged_in');
    }

    public static function checkAdmin(): bool
    {
        return Session::get('is_admin_logged_in', false) === true;
    }

    public static function admin(): ?object
    {
        if (!self::checkAdmin()) return null;
        return (object) [
            'pengguna_id' => Session::get('admin_id'),
            'nama'        => Session::get('admin_nama'),
            'username'    => Session::get('admin_username'),
            'role'        => Session::get('admin_role'),
        ];
    }

    public static function adminId(): ?int
    {
        return Session::get('admin_id');
    }

    public static function adminRole(): ?string
    {
        return Session::get('admin_role');
    }

    /**
     * Guard: redirect ke admin/login jika admin belum login
     * Opsional: cek role tertentu
     *
     * @param array $allowedRoles Daftar role yang diizinkan. Kosong = semua role admin.
     */
    public static function requireAdmin(array $allowedRoles = []): void
    {
        if (!self::checkAdmin()) {
            Session::flash('error', 'Silakan login sebagai admin.');
            header('Location: ' . APP_URL . '/admin/login');
            exit;
        }

        if (!empty($allowedRoles) && !in_array(self::adminRole(), $allowedRoles, true)) {
            Session::flash('error', 'Anda tidak memiliki akses ke halaman ini.');
            header('Location: ' . APP_URL . '/admin');
            exit;
        }
    }
}
