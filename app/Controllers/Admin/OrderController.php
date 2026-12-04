<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    public function index()
    {
        $status = (string) $this->request->getGet('status');
        $status = array_key_exists($status, order_status_list()) ? $status : '';

        return view('admin/orders/index', [
            'title'  => 'Pesanan',
            'orders' => (new OrderModel())->findAll($status),
            'status' => $status,
        ]);
    }

    public function detail(string $orderNumber)
    {
        $order = (new OrderModel())->findByNumber($orderNumber);

        if ($order === null) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('admin/orders/detail', [
            'title' => 'Pesanan ' . $order['order_number'],
            'order' => $order,
        ]);
    }
}
