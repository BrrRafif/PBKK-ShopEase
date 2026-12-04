<?php

namespace App\Controllers;

use App\Models\CartItemModel;

class CartController extends BaseController
{
    public function index()
    {
        $items = (new CartItemModel())->itemsFor((int) session('user_id'));

        return view('frontend/cart', [
            'title' => 'Keranjang',
            'items' => $items,
            'total' => array_sum(array_column($items, 'subtotal')),
        ]);
    }
}
