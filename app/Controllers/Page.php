<?php

namespace App\Controllers;
use App\Models\ProductModel;

class Page extends BaseController
{
    // DASHBOARD USER (landing page)
    public function dashboardUser()
    {
        return view('user/dashboard'); // ini view dashboard CoffeeCing
    }

    // Halaman Produk
    public function produk()
    {
        $model = new ProductModel();
        $data['products'] = $model->findAll();

        return view('page/produk', $data);
    }

    // Testimoni list
    public function testimoni()
    {
        return view('page/testimoni');
    }

    // Tentang
    public function tentang()
    {
        return view('page/tentang');
    }

    // Kontak
    public function kontak()
    {
        return view('page/kontak');
    }
}
