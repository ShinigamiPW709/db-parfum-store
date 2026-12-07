<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;
use App\Core\Setting;

class PengaturanController extends Controller
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function index()
    {
        $settings = Setting::all();
        
        $data = [
            'title' => 'Pengaturan Website',
            'settings' => $settings
        ];
        
        $this->view('admin/pengaturan/index', $data);
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/pengaturan');
            return;
        }

        $db = Database::getInstance();
        $uploadDir = BASE_PATH . '/public/assets/images/site/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        try {
            $db->beginTransaction();

            $currentSettings = Setting::all();

            // Text fields to update
            $textKeys = [
                'site_name', 'alamat', 'telepon', 'email', 'instagram', 'whatsapp'
            ];

            foreach ($textKeys as $key) {
                if (isset($_POST[$key])) {
                    Setting::set($key, trim($_POST[$key]));
                }
            }

            // Handle Manual URL inputs (if provided and no file uploaded)
            if (isset($_POST['logo_url_manual']) && trim($_POST['logo_url_manual']) !== '') {
                Setting::set('logo_url', trim($_POST['logo_url_manual']));
            }
            if (isset($_POST['favicon_url_manual']) && trim($_POST['favicon_url_manual']) !== '') {
                Setting::set('favicon_url', trim($_POST['favicon_url_manual']));
            }

            // 1. Handle Logo Removal
            if (!empty($_POST['hapus_logo']) && $_POST['hapus_logo'] === '1') {
                $oldLogo = $currentSettings['logo_url'] ?? '';
                if (!empty($oldLogo) && !str_starts_with($oldLogo, 'http')) {
                    $oldPath = BASE_PATH . '/public/' . ltrim($oldLogo, '/');
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                Setting::set('logo_url', '');
            }

            // 2. Handle Logo File Upload
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['logo'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

                if (!in_array($ext, $allowed)) {
                    throw new \Exception('Format logo tidak didukung. Gunakan JPG, PNG, WEBP, atau SVG.');
                }

                if ($file['size'] > 2 * 1024 * 1024) {
                    throw new \Exception('Ukuran logo maksimal 2MB.');
                }

                // Delete old logo file if local
                $oldLogo = $currentSettings['logo_url'] ?? '';
                if (!empty($oldLogo) && !str_starts_with($oldLogo, 'http')) {
                    $oldPath = BASE_PATH . '/public/' . ltrim($oldLogo, '/');
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $fileName = 'logo_' . time() . '.' . $ext;
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    Setting::set('logo_url', 'assets/images/site/' . $fileName);
                } else {
                    throw new \Exception('Gagal mengunggah file logo.');
                }
            }

            // 3. Handle Favicon Removal
            if (!empty($_POST['hapus_favicon']) && $_POST['hapus_favicon'] === '1') {
                $oldFav = $currentSettings['favicon_url'] ?? '';
                if (!empty($oldFav) && !str_starts_with($oldFav, 'http')) {
                    $oldPath = BASE_PATH . '/public/' . ltrim($oldFav, '/');
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                Setting::set('favicon_url', '');
            }

            // 4. Handle Favicon File Upload
            if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['favicon'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['ico', 'png', 'jpg', 'jpeg', 'svg', 'webp'];

                if (!in_array($ext, $allowed)) {
                    throw new \Exception('Format favicon tidak didukung. Gunakan ICO, PNG, SVG, JPG, atau WEBP.');
                }

                if ($file['size'] > 1024 * 1024) {
                    throw new \Exception('Ukuran favicon maksimal 1MB.');
                }

                // Delete old favicon file if local
                $oldFav = $currentSettings['favicon_url'] ?? '';
                if (!empty($oldFav) && !str_starts_with($oldFav, 'http')) {
                    $oldPath = BASE_PATH . '/public/' . ltrim($oldFav, '/');
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $fileName = 'favicon_' . time() . '.' . $ext;
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    Setting::set('favicon_url', 'assets/images/site/' . $fileName);
                } else {
                    throw new \Exception('Gagal mengunggah file favicon.');
                }
            }

            $db->commit();
            Setting::refresh();
            Session::flash('success', 'Pengaturan website berhasil disimpan.');
        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            Session::flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }

        $this->redirect('admin/pengaturan');
    }
}
