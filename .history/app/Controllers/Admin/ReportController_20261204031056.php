<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class ReportController extends BaseController
{
    public function index()
    {
        $from = (string) $this->request->getGet('from');
        $to   = (string) $this->request->getGet('to');

        $sales = (new OrderModel())->sales($from, $to);

        // Rekap per tanggal
        $daily = [];

        foreach ($sales as $order) {
            $date = substr($order['order_date'], 0, 10);
            $daily[$date] ??= ['orders' => 0, 'total' => 0];
            $daily[$date]['orders']++;
            $daily[$date]['total'] += $order['total'];
        }

        ksort($daily);

        return view('admin/reports/index', [
            'title' => 'Laporan Penjualan',
            'from'  => $from,
            'to'    => $to,
            'sales' => $sales,
            'daily' => $daily,
            'total' => array_sum(array_column($sales, 'total')),
        ]);
    }
}
