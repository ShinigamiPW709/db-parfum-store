<?php
/**
 * Konfigurasi Midtrans Payment Gateway
 * 
 * Keys diambil dari .env, TIDAK di-hardcode di sini.
 * Untuk mendapatkan keys, daftar di https://dashboard.sandbox.midtrans.com
 * Gunakan mode Sandbox untuk testing.
 */

use App\Config\Env;

// Set konfigurasi Midtrans
\Midtrans\Config::$serverKey = Env::get('MIDTRANS_SERVER_KEY', '');
\Midtrans\Config::$clientKey = Env::get('MIDTRANS_CLIENT_KEY', '');
\Midtrans\Config::$isProduction = Env::get('MIDTRANS_IS_PRODUCTION', 'false') === 'true';
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = false;

// Helper: generate unique order ID
function generateMidtransOrderId(int $pesananId): string
{
    return 'ORDER-' . $pesananId . '-' . time();
}
