<?php
namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\UserModel;
use App\Models\AdminModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $productModel = new ProductModel();
        $orderModel   = new OrderModel();
        $userModel    = new UserModel();

        // Ambil ringkasan
        $data = [
            'totalOrders'   => $orderModel->countAllResults(),
            'totalUsers'    => $userModel->where('role', 'user')->countAllResults(),
            'totalProducts' => $productModel->countAllResults(),
            'latestOrders'  => $orderModel->orderBy('created_at', 'DESC')->findAll(5),
        ];
        

        return view('admin/dashboard', $data);
    }
    public function updateStatus($id)
{
    $model = new \App\Models\OrderModel();
    $order = $model->find($id);

    if (!$order) {
        return redirect()->to('/admin/dashboard')->with('error', 'Pesanan tidak ditemukan.');
    }

    // Status 
    $nextStatus = match($order['status']) {
        'diproses' => 'dikirim',
        'dikirim'  => 'selesai',
        default    => 'selesai'
    };

    $model->update($id, ['status' => $nextStatus]);

    return redirect()->to('/admin/dashboard')->with('success', 'Status pesanan diperbarui.');
}
public function products()
{
    if (session()->get('role') !== 'admin') {
        return redirect()->to('/login');
    }

    $productModel = new ProductModel();
    $data['products'] = $productModel->findAll();

    return view('admin/products/index', $data);
}

public function createProduct()
{
    return view('admin/products/create');
}

public function storeProduct()
{
    $model = new ProductModel();
    $file = $this->request->getFile('image');

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $fileName = $file->getRandomName();
        $file->move('uploads', $fileName);

        $model->save([
            'name'        => $this->request->getPost('name'),
            'price'       => $this->request->getPost('price'),
            'description' => $this->request->getPost('description'),
            'image'       => $fileName
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan');
    }

    return redirect()->back()->with('error', 'Upload gambar gagal');
}


public function editProduct($id)
{
    $model = new ProductModel();
    $data['product'] = $model->find($id);
    return view('admin/products/edit', $data);
}

public function updateProduct($id)
{
    $model = new \App\Models\ProductModel();
    $product = $model->find($id);

    $data = [
        'name'        => $this->request->getPost('name'),
        'price'       => $this->request->getPost('price'),
        'description' => $this->request->getPost('description')
    ];

    // Tangani upload gambar baru
    $file = $this->request->getFile('image');
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move('uploads', $newName);
        $data['image'] = $newName;
    }

    $model->update($id, $data);

    return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
}


public function deleteProduct($id)
{
    $productModel   = new \App\Models\ProductModel();
    $orderItemModel = new \App\Models\OrderItemModel();

    // Cek apakah produk dipakai di order
    $usedInOrder = $orderItemModel->where('product_id', $id)->first();

    if ($usedInOrder) {
        return redirect()->to('/admin/products')
            ->with('error', '❌ Produk tidak bisa dihapus karena sudah digunakan di pesanan.');
    }

    // Hapus gambar jika ada
    $product = $productModel->find($id);
    if ($product && !empty($product['image'])) {
        $path = 'uploads/' . $product['image'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Hapus produk
    $productModel->delete($id);

    return redirect()->to('/admin/products')
        ->with('success', '✅ Produk berhasil dihapus.');
}


    public function profile()
    {
        $model = new AdminModel();
        $admin = $model->find(session('id'));
        return view('admin/profile_edit', ['admin' => $admin]);
    }

    public function update()
    {
        $model = new AdminModel();
        $adminId = session('id');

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
            $file->move('uploads/admins', $newName);
            $data['profile_picture'] = $newName;
            session()->set('profile_picture', $newName);
        }

        $model->update($adminId, $data);
        session()->set('username', $data['username']);
        session()->set('email', $data['email']);

        return redirect()->to('/admin/profile')->with('success', 'Profil berhasil diperbarui.');
        
    }

    
    public function generateHash()
{
    echo password_hash('123456', PASSWORD_DEFAULT);
}

}
