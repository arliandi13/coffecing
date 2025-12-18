<?php

namespace App\Controllers;

use App\Models\FeedbackModel;

class Feedback extends BaseController
{
    // ============================
    // CUSTOMER KIRIM PESAN
    // ============================
    public function submit()
    {
        $model = new FeedbackModel();

        $model->save([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'message' => $this->request->getPost('message'),
        ]);

        return redirect()->to('/contact')
                         ->with('success', 'Pesan berhasil dikirim!');
    }

    // ============================
    // ADMIN MELIHAT FEEDBACK
    // ============================
    public function list()
    {
        $session = session();

        // Validasi admin login
        if (!$session->has('role') || $session->get('role') !== 'admin') {
            return redirect()->to('/admin/login')->with('error', 'Akses ditolak.');
        }

        $model = new FeedbackModel();
        $data['feedback'] = $model->orderBy('created_at', 'DESC')->findAll();

        return view('admin/feedback_list', $data);
    }
}

