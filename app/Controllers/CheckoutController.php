<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\CartItemModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class CheckoutController extends BaseController
{
    public function index()
    {
        $items = (new CartItemModel())->itemsFor(UserModel::DEMO_CUSTOMER_ID);

        if ($items === []) {
            return redirect()->to(url_to('cart'));
        }

        $subtotal = array_sum(array_column($items, 'subtotal'));

        return view('frontend/checkout', [
            'title'     => 'Checkout',
            'items'     => $items,
            'addresses' => (new AddressModel())->forUser(UserModel::DEMO_CUSTOMER_ID),
            'subtotal'  => $subtotal,
            'shipping'  => OrderModel::SHIPPING_COST,
            'total'     => $subtotal + OrderModel::SHIPPING_COST,
        ]);
    }
}
