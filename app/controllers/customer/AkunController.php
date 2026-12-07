<?php
namespace App\Controllers\Customer;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Database;

class AkunController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        require_once MODEL_PATH . '/Pelanggan.php';
        $model = new \App\Models\Pelanggan();
        $pelanggan = $model->findById(Auth::customerId());
        if (!$pelanggan) {
            Auth::logoutCustomer();
            $this->redirect('login');
            return;
        }
        $this->view('customer/akun/index', [
            'title' => 'Pengaturan Akun',
            'pelanggan' => $pelanggan,
        ]);
    }

    public function update(): void
    {
        Auth::requireLogin();
        $tab = $_POST['tab'] ?? 'profil';
        $redirectUrl = $tab === 'alamat' ? 'akun?tab=alamat' : 'akun';
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $noTelepon = trim($_POST['no_telepon'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');
        $hapusFoto = isset($_POST['hapus_foto']) && $_POST['hapus_foto'] === '1';

        if (empty($nama) || empty($email)) {
            Session::flash('error', 'Nama dan email wajib diisi.');
            $this->redirect($redirectUrl);
            return;
        }

        // Check email uniqueness (exclude self)
        $db = Database::getInstance();
        $existing = $db->fetch("SELECT pelanggan_id FROM pelanggan WHERE email = ? AND pelanggan_id != ?", [$email, Auth::customerId()]);
        if ($existing) {
            Session::flash('error', 'Email sudah digunakan oleh akun lain.');
            $this->redirect($redirectUrl);
            return;
        }

        require_once MODEL_PATH . '/Pelanggan.php';
        $model = new \App\Models\Pelanggan();
        $currentPelanggan = $model->findById(Auth::customerId());

        $updateData = [
            'nama' => $nama,
            'email' => $email,
            'no_telepon' => $noTelepon,
            'alamat' => $alamat,
        ];

        if (isset($_POST['kota'])) {
            $updateData['kota'] = trim($_POST['kota']);
        }
        if (isset($_POST['kode_pos'])) {
            $updateData['kode_pos'] = trim($_POST['kode_pos']);
        }
        if (!empty($_POST['biteship_area_id'])) {
            $updateData['biteship_area_id'] = trim($_POST['biteship_area_id']);
        }
        if (!empty($_POST['biteship_area_name'])) {
            $updateData['biteship_area_name'] = trim($_POST['biteship_area_name']);
        }

        // Handle photo removal
        if ($hapusFoto) {
            if (!empty($currentPelanggan->foto) && file_exists(BASE_PATH . '/public/' . $currentPelanggan->foto)) {
                @unlink(BASE_PATH . '/public/' . $currentPelanggan->foto);
            }
            $updateData['foto'] = null;
        }

        // Handle new photo upload
        if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['foto'];
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExtensions)) {
                Session::flash('error', 'Format foto tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.');
                $this->redirect('akun');
                return;
            }

            // Max 2MB
            if ($file['size'] > 2 * 1024 * 1024) {
                Session::flash('error', 'Ukuran foto maksimal 2MB.');
                $this->redirect('akun');
                return;
            }

            // Check mime type with finfo if available
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($mime, $allowedMimes)) {
                    Session::flash('error', 'File yang diunggah bukan gambar valid.');
                    $this->redirect('akun');
                    return;
                }
            }

            $uploadDir = BASE_PATH . '/public/assets/images/profil/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Delete old photo if exists
            if (!empty($currentPelanggan->foto) && file_exists(BASE_PATH . '/public/' . $currentPelanggan->foto)) {
                @unlink(BASE_PATH . '/public/' . $currentPelanggan->foto);
            }

            $fileName = 'profil_' . Auth::customerId() . '_' . time() . '.' . $ext;
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $updateData['foto'] = 'assets/images/profil/' . $fileName;
            } else {
                Session::flash('error', 'Gagal mengunggah foto profil.');
                $this->redirect($redirectUrl);
                return;
            }
        }

        $model->update(Auth::customerId(), $updateData);

        // Update session data
        $updatedPelanggan = $model->findById(Auth::customerId());
        Auth::updateCustomerSession($updatedPelanggan);

        Session::flash('success', $tab === 'alamat' ? 'Alamat berhasil diperbarui.' : 'Profil berhasil diperbarui.');
        $this->redirect($redirectUrl);
    }

    public function updatePassword(): void
    {
        Auth::requireLogin();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        require_once MODEL_PATH . '/Pelanggan.php';
        $model = new \App\Models\Pelanggan();
        $pelanggan = $model->findById(Auth::customerId());

        if (!$pelanggan) {
            Auth::logoutCustomer();
            $this->redirect('login');
            return;
        }

        $hasPassword = !empty($pelanggan->password);

        // If user already has a password, verify current password
        if ($hasPassword) {
            if (empty($currentPassword)) {
                Session::flash('error', 'Password saat ini wajib diisi.');
                $this->redirect('akun?tab=keamanan');
                return;
            }

            if (!password_verify($currentPassword, $pelanggan->password)) {
                Session::flash('error', 'Password saat ini salah.');
                $this->redirect('akun?tab=keamanan');
                return;
            }
        }

        if (empty($newPassword)) {
            Session::flash('error', 'Password baru wajib diisi.');
            $this->redirect('akun?tab=keamanan');
            return;
        }

        if (strlen($newPassword) < 6) {
            Session::flash('error', 'Password baru minimal 6 karakter.');
            $this->redirect('akun?tab=keamanan');
            return;
        }

        if ($newPassword !== $confirmPassword) {
            Session::flash('error', 'Konfirmasi password baru tidak cocok.');
            $this->redirect('akun?tab=keamanan');
            return;
        }

        $model->updatePassword(Auth::customerId(), password_hash($newPassword, PASSWORD_DEFAULT));

        $msg = $hasPassword 
            ? 'Password berhasil diperbarui.' 
            : 'Password berhasil dibuat. Anda sekarang dapat login menggunakan email dan password.';
        Session::flash('success', $msg);
        $this->redirect('akun?tab=keamanan');
    }
}
