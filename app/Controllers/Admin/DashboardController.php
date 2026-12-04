<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $orderModel   = new OrderModel();
        $productModel = new ProductModel();

        return view('admin/dashboard', [
            'title'         => 'Dashboard',
            'totalProducts' => count($productModel->findAll()),
            'totalCustomer' => count((new UserModel())->customers()),
            'totalOrders'   => count($orderModel->findAll()),
            'totalSales'    => array_sum(array_column($orderModel->sales(), 'total')),
            'pending'       => $orderModel->countByStatus()['pending_payment'],
            'statusCounts'  => $orderModel->countByStatus(),
            'waiting'       => count($orderModel->waitingVerification()),
            'recentOrders'  => array_slice($orderModel->findAll(), 0, 5),
            'lowStock'      => $productModel->lowStock(10),
        ]);
    }
}
