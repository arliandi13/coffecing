<?php

namespace App\Controllers;
use App\Models\AdminModel;

class AdminAuth extends BaseController
{
    public function store()
    {
        $model = new AdminModel();

        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];

        $file = $this->request->getFile('profile_picture');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/admins', $newName);
            $data['profile_picture'] = $newName;
        }

        $model->save($data);
        return redirect()->to('/admin/manage')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function create()
{
    return view('admin/add');
}

}
