<?php
namespace App\Controllers;
use App\Models\AdminModel;

class AdminManagement extends BaseController
{
    public function index()
    {
        $model = new AdminModel();
        $data['admins'] = $model->findAll();
        return view('admin/admin_list', $data);
    }

    public function edit($id)
    {
        $model = new AdminModel();
        $data['admin'] = $model->find($id);
        return view('admin/admin_edit', $data);
    }

    public function update($id)
    {
        $model = new AdminModel();
        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $file = $this->request->getFile('profile_picture');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/admin', $newName);
            $data['profile_picture'] = $newName;
        }

        $model->update($id, $data);
        return redirect()->to('/admin/manage')->with('success', 'Admin berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new AdminModel();
        $model->delete($id);
        return redirect()->to('/admin/manage')->with('success', 'Admin berhasil dihapus.');
    }
}
