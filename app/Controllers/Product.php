<?php

namespace App\Controllers;
use App\Models\ProductModel;

class Product extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $data['products'] = $this->productModel->findAll();
        return view('admin/products/index', $data);
    }

    public function create()
    {
        return view('admin/products/create');
    }

    public function store()
    {
        $file = $this->request->getFile('image');
        $imageName = null;

        if ($file && $file->isValid()) {
            $imageName = $file->getRandomName();
            $file->move('uploads', $imageName);
        }

        $this->productModel->save([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'image'       => $imageName,
        ]);

        return redirect()->to('/admin/products');
    }

    public function edit($id)
    {
        $data['product'] = $this->productModel->find($id);
        return view('admin/products/edit', $data);
    }

    public function update($id)
    {
        $file = $this->request->getFile('image');
        $product = $this->productModel->find($id);
        $imageName = $product['image'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($imageName && file_exists('uploads/' . $imageName)) {
                unlink('uploads/' . $imageName);
            }
            $imageName = $file->getRandomName();
            $file->move('uploads', $imageName);
        }

        $this->productModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'image'       => $imageName,
        ]);

        return redirect()->to('/admin/products');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if ($product && $product['image'] && file_exists('uploads/' . $product['image'])) {
            unlink('uploads/' . $product['image']);
        }

        $this->productModel->delete($id);
        return redirect()->to('/admin/products');
    }
}
