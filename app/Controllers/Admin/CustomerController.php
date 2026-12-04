<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\UserModel;

class CustomerController extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();

        $customers = array_map(static function ($customer) use ($orderModel) {
            $orders = $orderModel->forUser($customer['id_user']);

            $customer['order_count'] = count($orders);

            return $customer;
        }, (new UserModel())->customers());

        return view('admin/customers/index', [
            'title'     => 'Pelanggan',
            'customers' => $customers,
        ]);
    }
}
