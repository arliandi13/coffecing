<?php

namespace App\Controllers;

class User extends BaseController
{
    // Semua fitur user sudah tidak digunakan lagi
    // Karena customer tidak memiliki login

    public function dashboard()
    {
        return redirect()->to('/')->with('error', 'Halaman tidak tersedia.');
    }

    public function profile()
    {
        return redirect()->to('/')->with('error', 'Halaman tidak tersedia.');
    }

    public function update()
    {
        return redirect()->to('/')->with('error', 'Halaman tidak tersedia.');
    }
}

