<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Config\Env;
use App\Models\Pelanggan;

class GoogleAuthController extends Controller
{
    /**
     * Redirect user to Google OAuth consent / account selector
     */
    public function redirectToGoogle(): void
    {
        if (Auth::checkCustomer()) {
            $this->redirect('akun');
            return;
        }

        $clientId = Env::get('GOOGLE_CLIENT_ID');
        $redirectUri = Env::get('GOOGLE_REDIRECT_URI', APP_URL . '/auth/google/callback');

        if (empty($clientId)) {
            Session::flash('error', 'Google Client ID belum dikonfigurasi.');
            $this->redirect('login');
            return;
        }

        // Generate CSRF state
        $state = bin2hex(random_bytes(16));
        Session::set('google_oauth_state', $state);

        $params = [
            'client_id'     => $clientId,
            'redirect_uri'  => $redirectUri,
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'access_type'   => 'online',
            'prompt'        => 'select_account',
        ];

        $googleUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
        header('Location: ' . $googleUrl);
        exit;
    }

    /**
     * Handle callback from Google OAuth
     */
    public function callback(): void
    {
        if (Auth::checkCustomer()) {
            $this->redirect('akun');
            return;
        }

        // Check for error from Google
        if (!empty($_GET['error'])) {
            Session::flash('error', 'Login Google dibatalkan atau terjadi kesalahan.');
            $this->redirect('login');
            return;
        }

        // Verify CSRF state
        $state = $_GET['state'] ?? '';
        $savedState = Session::get('google_oauth_state');
        Session::remove('google_oauth_state');

        if (empty($state) || $state !== $savedState) {
            Session::flash('error', 'Sesi otorisasi Google kedaluwarsa atau tidak valid. Silakan coba kembali.');
            $this->redirect('login');
            return;
        }

        $code = $_GET['code'] ?? '';
        if (empty($code)) {
            Session::flash('error', 'Kode otorisasi Google tidak ditemukan.');
            $this->redirect('login');
            return;
        }

        $clientId = Env::get('GOOGLE_CLIENT_ID');
        $clientSecret = Env::get('GOOGLE_CLIENT_SECRET');
        $redirectUri = Env::get('GOOGLE_REDIRECT_URI', APP_URL . '/auth/google/callback');

        // Exchange code for Access Token
        $tokenResponse = $this->exchangeCodeForToken($code, $clientId, $clientSecret, $redirectUri);
        if (!$tokenResponse || empty($tokenResponse['access_token'])) {
            $errorMsg = $tokenResponse['error_description'] ?? 'Gagal menukar kode otorisasi dengan token Google.';
            Session::flash('error', $errorMsg);
            $this->redirect('login');
            return;
        }

        $accessToken = $tokenResponse['access_token'];

        // Fetch User Profile from Google
        $googleUser = $this->fetchGoogleUserProfile($accessToken);
        if (!$googleUser || empty($googleUser['sub']) || empty($googleUser['email'])) {
            Session::flash('error', 'Gagal mengambil informasi profil dari akun Google Anda.');
            $this->redirect('login');
            return;
        }

        $googleId = $googleUser['sub'];
        $email    = strtolower(trim($googleUser['email']));
        $name     = trim($googleUser['name'] ?? ($googleUser['given_name'] ?? 'Pelanggan'));
        $picture  = $googleUser['picture'] ?? null;

        require_once MODEL_PATH . '/Pelanggan.php';
        $model = new Pelanggan();

        // 1. Check if user already exists by google_id
        $pelanggan = $model->findByGoogleId($googleId);

        if ($pelanggan) {
            // Update photo if currently empty or starts with http, and picture available
            if (!empty($picture) && (empty($pelanggan->foto) || str_starts_with($pelanggan->foto, 'http'))) {
                $savedPhoto = $this->saveGoogleAvatarLocally($pelanggan->pelanggan_id, $picture);
                if ($savedPhoto) {
                    $model->update($pelanggan->pelanggan_id, ['foto' => $savedPhoto]);
                    $pelanggan->foto = $savedPhoto;
                }
            }
        } else {
            // 2. Check if user exists by email (linked account)
            $pelanggan = $model->findByEmail($email);
            if ($pelanggan) {
                $updateData = ['google_id' => $googleId];
                if (!empty($picture) && (empty($pelanggan->foto) || str_starts_with($pelanggan->foto, 'http'))) {
                    $savedPhoto = $this->saveGoogleAvatarLocally($pelanggan->pelanggan_id, $picture);
                    if ($savedPhoto) {
                        $updateData['foto'] = $savedPhoto;
                        $pelanggan->foto = $savedPhoto;
                    }
                }
                $model->update($pelanggan->pelanggan_id, $updateData);
                $pelanggan->google_id = $googleId;
            } else {
                // 3. Register brand new customer
                $newId = $model->create([
                    'nama'       => $name,
                    'email'      => $email,
                    'google_id'  => $googleId,
                    'foto'       => null,
                    'password'   => null,
                    'no_telepon' => null,
                    'alamat'     => null,
                ]);
                $savedPhoto = $this->saveGoogleAvatarLocally($newId, $picture);
                if ($savedPhoto) {
                    $model->update($newId, ['foto' => $savedPhoto]);
                }
                $pelanggan = $model->findById($newId);
            }
        }

        if (!$pelanggan) {
            Session::flash('error', 'Gagal memproses akun pengguna.');
            $this->redirect('login');
            return;
        }

        if ($pelanggan->status !== 'aktif') {
            Session::flash('error', 'Akun Anda sedang dinonaktifkan. Hubungi layanan pelanggan.');
            $this->redirect('login');
            return;
        }

        // Login user
        Auth::loginCustomer($pelanggan);
        Session::flash('success', 'Selamat datang, ' . $pelanggan->nama . '! Berhasil masuk dengan Google.');
        $this->redirect('beranda');
    }

    /**
     * Send HTTP POST to Google Token endpoint
     */
    private function exchangeCodeForToken(string $code, string $clientId, string $clientSecret, string $redirectUri): ?array
    {
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'code'          => $code,
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri'  => $redirectUri,
            'grant_type'    => 'authorization_code',
        ]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (!$response || $httpCode >= 400) {
            return json_decode($response ?: '{}', true) ?: null;
        }

        return json_decode($response, true);
    }

    /**
     * Send HTTP GET to Google UserInfo endpoint
     */
    private function fetchGoogleUserProfile(string $accessToken): ?array
    {
        $ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json',
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (!$response || $httpCode !== 200) {
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Download avatar from Google URL and save locally
     */
    private function saveGoogleAvatarLocally(int $pelangganId, ?string $pictureUrl): ?string
    {
        if (empty($pictureUrl)) {
            return null;
        }

        $uploadDir = BASE_PATH . '/public/assets/images/profil/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = 'profil_' . $pelangganId . '_' . time() . '.jpg';
        $targetPath = $uploadDir . $fileName;

        $ch = curl_init($pictureUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $imageData = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && !empty($imageData)) {
            if (file_put_contents($targetPath, $imageData) !== false) {
                return 'assets/images/profil/' . $fileName;
            }
        }

        return $pictureUrl;
    }
}

