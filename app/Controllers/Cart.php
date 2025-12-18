<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use Midtrans\Config;
use Midtrans\Snap;

class Cart extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
        helper('cookie');
    }

    public function index()
    {
        $cart = $this->session->get('cart') ?? [];
        return view('user/cart', ['items' => $cart]);
    }

    public function add($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        } else {
            $cart[$id] = [
                'id'    => $product['id'],
                'name'  => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'qty'   => 1
            ];
        }

        $this->session->set('cart', $cart);
        return redirect()->to('/cart');
    }

    public function plus($id)
    {
        $cart = $this->session->get('cart');
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        }
        $this->session->set('cart', $cart);
        return redirect()->to('/cart');
    }

    public function minus($id)
    {
        $cart = $this->session->get('cart');
        if (isset($cart[$id])) {
            $cart[$id]['qty'] -= 1;
            if ($cart[$id]['qty'] <= 0) {
                unset($cart[$id]);
            }
        }
        $this->session->set('cart', $cart);
        return redirect()->to('/cart');
    }

    public function delete($id)
    {
        $cart = $this->session->get('cart');
        unset($cart[$id]);
        $this->session->set('cart', $cart);
        return redirect()->to('/cart');
    }

    public function clear()
    {
        $this->session->remove('cart');
        return redirect()->to('/cart');
    }

    public function checkout()
    {
        $cart = $this->session->get('cart') ?? [];

        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang masih kosong.');
        }

        return view('user/checkout', ['items' => $cart]);
    }

    // =========================
    // MIDTRANS CHECKOUT (FINAL)
    // =========================
    public function confirm()
    {
        $cart = session()->get('cart');

        if (!$cart || count($cart) == 0) {
            return $this->response->setJSON(['error' => 'Cart kosong']);
        }

        // =====================
        // HITUNG TOTAL
        // =====================
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        // =====================
        // SIMPAN ORDER KE DB
        // =====================
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        $orderData = [
            'customer_name'  => $this->request->getPost('name'),
            'customer_phone' => $this->request->getPost('phone'),
            'payment_method' => 'MIDTRANS',
            'total'          => $total,
            'status'         => 'pending',
            'date'           => date('Y-m-d')
        ];

        $orderModel->insert($orderData);
        $orderID = $orderModel->getInsertID();

        foreach ($cart as $item) {
            $orderItemModel->insert([
                'order_id'   => $orderID,
                'product_id' => $item['id'],
                'qty'        => $item['qty'],
                'price'      => $item['price']
            ]);
        }

        // =====================
        // MIDTRANS CONFIG
        // =====================
        Config::$serverKey    = getenv('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false; // sandbox
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        $params = [
            'transaction_details' => [
                'order_id'     => 'ORDER-' . $orderID,
                'gross_amount' => $total
            ],
            'customer_details' => [
                'first_name' => $orderData['customer_name'],
                'phone'      => $orderData['customer_phone']
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        return $this->response->setJSON([
            'snapToken' => $snapToken,
            'order_id'  => $orderID
        ]);
    }
}
