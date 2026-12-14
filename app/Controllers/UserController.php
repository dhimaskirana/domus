<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController {
    protected $userModel;
    protected $db;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->db        = \Config\Database::connect();
    }

    public function index() {
        $data = [
            'title'      => 'Manajemen User',
            'users'      => $this->userModel->getUsersWithLingkungan(),
            'lingkungan' => $this->db->table('lingkungan')->get()->getResultArray(),
        ];

        return view('users/index', $data);
    }

    public function store() {
        $rules = [
            'username' => 'required|alpha_numeric_space|min_length[3]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[superadmin,admin_sekretariat,admin_lingkungan]',
        ];

        // Jika Role Admin Lingkungan, Wajib Pilih Lingkungan
        if ($this->request->getPost('role') === 'admin_lingkungan') {
            $rules['lingkungan_id'] = 'required|numeric';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role         = $this->request->getPost('role');
        $lingkunganId = ($role === 'admin_lingkungan') ? $this->request->getPost('lingkungan_id') : null;

        $this->userModel->insert([
            'username'      => $this->request->getPost('username'),
            'email'         => $this->request->getPost('email'),
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'          => $role,
            'lingkungan_id' => $lingkunganId,
        ]);

        return redirect()->to('/users')->with('success', 'User berhasil ditambahkan.');
    }

    public function update($id) {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User tidak ditemukan.');
        }

        $rules = [
            'username' => "required|alpha_numeric_space|min_length[3]|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'     => 'required|in_list[superadmin,admin_sekretariat,admin_lingkungan]',
        ];

        // Jika Role Admin Lingkungan, Wajib Pilih Lingkungan
        if ($this->request->getPost('role') === 'admin_lingkungan') {
            $rules['lingkungan_id'] = 'required|numeric';
        }

        // Validasi password opsional
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role         = $this->request->getPost('role');
        $lingkunganId = ($role === 'admin_lingkungan') ? $this->request->getPost('lingkungan_id') : null;

        $updateData = [
            'username'      => $this->request->getPost('username'),
            'email'         => $this->request->getPost('email'),
            'role'          => $role,
            'lingkungan_id' => $lingkunganId,
        ];

        if ($this->request->getPost('password')) {
            $updateData['password'] = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $updateData);

        return redirect()->to('/users')->with('success', 'Data user berhasil diperbarui.');
    }

    public function delete($id) {
        // Proteksi: Tidak bisa menghapus akun sendiri yang sedang login
        if ($id == session()->get('user_id')) {
            return redirect()->to('/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $this->userModel->delete($id);

        return redirect()->to('/users')->with('success', 'User berhasil dihapus.');
    }
}
