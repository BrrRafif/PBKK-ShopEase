<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrderController extends BaseController
{
    /**
     * Operator hanya boleh membuka pesanan yang sudah dibayar
     * (processing, shipped, completed).
     */
    public function detail(string $orderNumber)
    {
        $order = (new OrderModel())->findByNumber($orderNumber);

        if ($order === null || ! in_array($order['order_status'], ['processing', 'shipped', 'completed'], true)) {
            throw PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('admin/orders/detail', [
            'title' => 'Pesanan ' . $order['order_number'],
            'area'  => 'operator',
            'order' => $order,
        ]);
    }
}
