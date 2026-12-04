<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class PaymentController extends BaseController
{
    public function index()
    {
        return view('admin/payments/index', [
            'title'  => 'Verifikasi Pembayaran',
            'orders' => (new OrderModel())->waitingVerification(),
        ]);
    }
}
