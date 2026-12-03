<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index()
    {
        return view('frontend/orders', [
            'title'  => 'Pesanan Saya',
            'orders' => (new OrderModel())->forUser(UserModel::DEMO_CUSTOMER_ID),
        ]);
    }

    /**
     * /orders/{nomor-pesanan}
     * Customer hanya boleh membuka pesanan miliknya (BR-006).
     */
    public function detail(string $orderNumber)
    {
        $order = (new OrderModel())->findByNumber($orderNumber);

        if ($order === null || $order['id_user'] !== UserModel::DEMO_CUSTOMER_ID) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('frontend/order_detail', [
            'title' => 'Pesanan ' . $order['order_number'],
            'order' => $order,
        ]);
    }
}
