<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController {
    public function login() {
        // Jika sudah login, lempar langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/login');
    }

    public function processLogin() {
        $rules = [
            'login'    => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $login    = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByUsernameOrEmail($login);

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username/Email atau Password salah.');
        }

        // Set Data Session User
        $sessionData = [
            'user_id'       => $user['id'],
            'username'      => $user['username'],
            'email'         => $user['email'],
            'role'          => $user['role'],
            'lingkungan_id' => $user['lingkungan_id'] ? (int)$user['lingkungan_id'] : null, // Dipastikan ter-cast ke integer
            'isLoggedIn'    => true,
        ];

        session()->set($sessionData);

        return redirect()->to('/')->with('success', 'Selamat datang kembali, ' . $user['username'] . '!');
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login?logout=true');
    }
}
