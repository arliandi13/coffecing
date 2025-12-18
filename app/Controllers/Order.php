<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;

class Order extends BaseController
{
    public function __construct()
    {
        // Load helper cookie supaya get_cookie / set_cookie bisa dipakai
        helper('cookie');
    }

    // ================================
    // FUNGSI REPEAT ORDER TANPA LOGIN
    // ================================
    public function repeat($id)
    {
        $orderItemModel = new OrderItemModel();
        $productModel   = new ProductModel();

        $items = $orderItemModel->where('order_id', $id)->findAll();
        $cart  = session()->get('cart') ?? [];

        foreach ($items as $item) {
            $product = $productModel->find($item['product_id']);

            if (!$product) continue;

            if (isset($cart[$product['id']])) {
                $cart[$product['id']]['qty'] += $item['qty'];
            } else {
                $cart[$product['id']] = [
                    'id'    => $product['id'],
                    'name'  => $product['name'],
                    'price' => $product['price'],
                    'qty'   => $item['qty'],
                    'image' => $product['image'] ?? ''
                ];
            }
        }

        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', 'Produk telah ditambahkan kembali ke keranjang.');
    }

    // ======================================
    // FUNGSI RIWAYAT ORDER UNTUK GUEST USER
    // ======================================
    public function history()
    {
        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();

        // Ambil guest_id dari cookie
        $guestId = get_cookie('guest_id');
        if (!$guestId) {
            $guestId = bin2hex(random_bytes(8));
            set_cookie('guest_id', $guestId, 3600*24*30); // 30 hari
        }

        // Ambil semua order milik guest_id ini
        $orders = $orderModel->where('guest_id', $guestId)
                            ->orderBy('date', 'DESC')
                            ->findAll();

        $productModel = new \App\Models\ProductModel();

        // Tambahkan items ke masing-masing order dengan JOIN
        foreach ($orders as &$order) {
            $builder = $orderItemModel->builder();
            $builder->select('order_items.*, products.name as product_name, products.image');
            $builder->join('products', 'products.id = order_items.product_id', 'left');
            $builder->where('order_items.order_id', $order['id']);
            $items = $builder->get()->getResultArray();

            $order['items'] = $items;
        }

        return view('user/order_history', ['orders' => $orders]);
    }

}
