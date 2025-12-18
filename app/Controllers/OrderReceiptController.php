<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;

class OrderReceiptController extends BaseController
{
    public function index($order_id)
    {
        $orderModel      = new OrderModel();
        $orderItemsModel = new OrderItemModel();

        // Ambil data order
        $order = $orderModel->find($order_id);

        if (!$order) {
            return redirect()->to('/')->with('error', 'Data pesanan tidak ditemukan');
        }

        // Ambil item order + join product
        $items = $orderItemsModel
            ->select('order_items.*, products.name, products.image')
            ->join('products', 'products.id = order_items.product_id')
            ->where('order_id', $order_id)
            ->findAll();

        // Data customer
        $customer = [
            'name'  => $order['customer_name'],
            'phone' => $order['customer_phone'],
        ];

        return view('receipt', [
            'order'    => $order,
            'items'    => $items,
            'customer' => $customer
        ]);
    }
}
