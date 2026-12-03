<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $counts     = $productModel->countByCategory();
        $categories = array_map(static function ($category) use ($counts) {
            $category['total'] = $counts[$category['id_category']] ?? 0;

            return $category;
        }, $categoryModel->findActive());

        return view('frontend/home', [
            'title'       => 'Beranda',
            'categories'  => $categories,
            'latest'      => $productModel->latest(4),
            'bestSellers' => $productModel->bestSellers(4),
        ]);
    }

    public function about()
    {
        $orderModel = new \App\Models\OrderModel();

        return view('frontend/about', [
            'title' => 'Tentang Kami',
            'stats' => [
                'Produk'          => count((new ProductModel())->findActive()),
                'Kategori'        => count((new CategoryModel())->findActive()),
                'Pelanggan'       => count((new \App\Models\UserModel())->customers()),
                'Pesanan selesai' => $orderModel->countByStatus()['completed'],
            ],
        ]);
    }

    public function contact()
    {
        return view('frontend/contact', ['title' => 'Kontak']);
    }
}
