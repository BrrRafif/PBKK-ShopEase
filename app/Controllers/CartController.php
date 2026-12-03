<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\UserModel;

class CartController extends BaseController
{
    public function index()
    {
        $items = (new CartItemModel())->itemsFor(UserModel::DEMO_CUSTOMER_ID);

        return view('frontend/cart', [
            'title' => 'Keranjang',
            'items' => $items,
            'total' => array_sum(array_column($items, 'subtotal')),
        ]);
    }
}
