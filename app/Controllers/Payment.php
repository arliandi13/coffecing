<?php

namespace App\Controllers;

use Midtrans\Config;
use Midtrans\Snap;
use Config\Midtrans;

class Payment extends BaseController
{
    public function __construct()
    {
        $midtrans = new Midtrans();

        Config::$serverKey    = $midtrans->serverKey;
        Config::$isProduction = $midtrans->isProduction;
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    // halaman checkout
    public function checkout()
    {
        $orderId = 'KOPI-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => 25000
            ],
            'item_details' => [
                [
                    'id' => 'kopi-01',
                    'price' => 25000,
                    'quantity' => 1,
                    'name' => 'Kopi Latte'
                ]
            ],
            'customer_details' => [
                'first_name' => 'Pelanggan',
                'email' => 'pelanggan@mail.com'
            ]
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('checkout', [
            'snapToken' => $snapToken
        ]);
    }

    // callback dari midtrans
    public function callback()
    {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if ($data['transaction_status'] === 'settlement') {
            // update status pesanan ke "LUNAS"
        }

        return $this->response->setJSON(['status' => 'ok']);
    }
}
