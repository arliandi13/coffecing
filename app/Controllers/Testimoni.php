<?php

namespace App\Controllers;

use App\Models\TestimoniModel;

class Testimoni extends BaseController
{
    // ============================
    // HALAMAN FORM ISI TESTIMONI
    // ============================
    public function create($order_id)
    {
        return view('user/testimoni_form', [
            'order_id' => $order_id
        ]);
    }

    // ============================
    // SIMPAN TESTIMONI TANPA LOGIN
    // ============================
    public function save()
    {
        $model = new TestimoniModel();

        $model->save([
            'order_id' => $this->request->getPost('order_id'),
            'komentar' => $this->request->getPost('komentar'),
            'rating'   => $this->request->getPost('rating'),
            'user_id'  => null  // karena customer tidak login
        ]);

        return redirect()->to('/testimoni')
                         ->with('success', 'Terima kasih! Testimoni Anda telah disimpan.');
    }

    // ============================
    // MENAMPILKAN SEMUA TESTIMONI
    // ============================
    public function index()
    {
        $model = new TestimoniModel();

        $testimoni = $model->orderBy('created_at', 'DESC')->findAll();

        return view('user/testimoni_list', [
            'testimoni' => $testimoni
        ]);
    }
}

