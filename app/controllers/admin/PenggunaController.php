<?php
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;

class PenggunaController extends Controller
{
    private $penggunaModel;

    public function __construct()
    {
        Auth::requireAdmin(['super_admin']);
        require_once MODEL_PATH . '/Pengguna.php';
        $this->penggunaModel = new \App\Models\Pengguna();
    }

    public function index()
    {
        $pengguna = $this->penggunaModel->findAll();
        $this->view('admin/pengguna/index', ['pengguna' => $pengguna]);
    }

    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/pengguna');
            return;
        }

        $nama = $_POST['nama'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if (empty($nama) || empty($username) || empty($password) || empty($role)) {
            Session::flash('error', 'Semua kolom harus diisi.');
            $this->redirect('/admin/pengguna');
            return;
        }

        if (strlen($password) < 6) {
            Session::flash('error', 'Password minimal 6 karakter.');
            $this->redirect('/admin/pengguna');
            return;
        }

        if (!in_array($role, ['super_admin', 'admin_produk', 'admin_pesanan'])) {
            Session::flash('error', 'Role tidak valid.');
            $this->redirect('/admin/pengguna');
            return;
        }

        // Check if username exists
        $existing = $this->penggunaModel->findByUsername($username);
        if ($existing) {
            Session::flash('error', 'Username sudah digunakan.');
            $this->redirect('/admin/pengguna');
            return;
        }

        $data = [
            'nama' => $nama,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role
        ];

        if ($this->penggunaModel->create($data)) {
            Session::flash('success', 'Pengguna berhasil ditambahkan.');
        } else {
            Session::flash('error', 'Gagal menambahkan pengguna.');
        }

        $this->redirect('/admin/pengguna');
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/pengguna');
            return;
        }

        $nama = $_POST['nama'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if (empty($nama) || empty($username) || empty($role)) {
            Session::flash('error', 'Nama, username, dan role harus diisi.');
            $this->redirect('/admin/pengguna');
            return;
        }

        if (!in_array($role, ['super_admin', 'admin_produk', 'admin_pesanan'])) {
            Session::flash('error', 'Role tidak valid.');
            $this->redirect('/admin/pengguna');
            return;
        }

        $existing = $this->penggunaModel->findByUsername($username);
        if ($existing && $existing->pengguna_id != $id) {
            Session::flash('error', 'Username sudah digunakan oleh pengguna lain.');
            $this->redirect('/admin/pengguna');
            return;
        }

        $data = [
            'nama' => $nama,
            'username' => $username,
            'role' => $role
        ];

        if (!empty($password)) {
            if (strlen($password) < 6) {
                Session::flash('error', 'Password minimal 6 karakter.');
                $this->redirect('/admin/pengguna');
                return;
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($this->penggunaModel->update($id, $data)) {
            Session::flash('success', 'Data pengguna berhasil diperbarui.');
        } else {
            Session::flash('error', 'Gagal memperbarui data pengguna.');
        }

        $this->redirect('/admin/pengguna');
    }

    public function hapus($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/pengguna');
            return;
        }

        if (Auth::adminId() == $id) {
            Session::flash('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
            $this->redirect('/admin/pengguna');
            return;
        }

        if ($this->penggunaModel->delete($id)) {
            Session::flash('success', 'Pengguna berhasil dihapus.');
        } else {
            Session::flash('error', 'Gagal menghapus pengguna.');
        }

        $this->redirect('/admin/pengguna');
    }
}
