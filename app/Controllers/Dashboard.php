<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends BaseController
{
    public function admin()
{
    $session = session();
    if (!$session->has('role') || $session->get('role') !== 'admin') {
        return redirect()->to('/login')->with('error', 'Akses ditolak.');
    }
    return view('dashboard/admin');
}

public function user()
{
    $session = session();
    if (!$session->has('role') || $session->get('role') !== 'user') {
        return redirect()->to('/login')->with('error', 'Akses ditolak.');
    }
    return view('dashboard/user');
}

}
