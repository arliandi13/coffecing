<?php

namespace App\Controllers;

class Home extends BaseController
{
    // Halaman beranda customer
    public function index(): string
    {
        return view('index'); // tampilkan halaman landing / beranda
    }
}

