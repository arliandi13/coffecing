<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    // ============================
    // HALAMAN LOGIN ADMIN
    // ============================
    public function login()
    {
        return view('auth/login');
    }

    // ============================
    // PROSES LOGIN ADMIN
    // ============================
    public function loginProcess()
    {
        $session = session();

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Coba login sebagai admin
        $adminModel = new AdminModel();
        $admin = $adminModel->where('email', $email)->first();

        if ($admin && password_verify($password, $admin['password'])) {

            $session->set([
                'id'              => $admin['id'],
                'username'        => $admin['username'],
                'email'           => $admin['email'],
                'role'            => 'admin',
                'profile_picture' => $admin['profile_picture'] ?? null,
                'isLoggedIn'      => true
            ]);

            return redirect()->to('/admin/dashboard');
        }

        // Jika gagal login admin
        return redirect()->back()->with('error', 'Email atau password salah');
    }

    // ============================
    // LOGOUT ADMIN
    // ============================
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/'); // kembali ke halaman utama customer
    }

    // ============================
    // MEMBUAT HASH PASSWORD
    // ============================
    public function hash()
    {
        echo password_hash('123456', PASSWORD_DEFAULT);
    }
}

