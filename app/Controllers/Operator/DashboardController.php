<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $counts     = $orderModel->countByStatus();

        return view('operator/dashboard', [
            'title'      => 'Dashboard Operator',
            'area'       => 'operator',
            'orders'     => $orderModel->fulfillmentQueue(),
            'processing' => $counts['processing'],
            'shipped'    => $counts['shipped'],
            'completed'  => $counts['completed'],
        ]);
    }
}
