<?php

namespace App\Models;

/**
 * Data sementara tabel `cart_items` (HOL Praktikum 8).
 * Item hanya menyimpan id produk dan jumlah. Harga selalu diambil
 * ulang dari ProductModel, karena harga dari browser tidak dipercaya.
 */
class CartItemModel
{
    protected array $items = [
        ['id_cart_item' => 1, 'id_cart' => 1, 'id_product' => 1, 'quantity' => 1],
        ['id_cart_item' => 2, 'id_cart' => 1, 'id_product' => 16, 'quantity' => 2],
        ['id_cart_item' => 3, 'id_cart' => 1, 'id_product' => 7, 'quantity' => 1],
    ];

    /**
     * Item keranjang milik user beserta data produk terbaru.
     * Subtotal = harga katalog x jumlah.
     */
    public function itemsFor(int $idUser): array
    {
        $cart = (new CartModel())->findByUser($idUser);

        if ($cart === null) {
            return [];
        }

        $productModel = new ProductModel();
        $result       = [];

        foreach ($this->items as $row) {
            if ($row['id_cart'] !== $cart['id_cart']) {
                continue;
            }

            $product = $productModel->find($row['id_product']);

            if ($product === null) {
                continue;
            }

            $result[] = [
                'id_cart_item' => $row['id_cart_item'],
                'product'      => $product,
                'quantity'     => $row['quantity'],
                'subtotal'     => $product['price'] * $row['quantity'],
                'available'    => $product['status'] === 'active' && $product['stock'] >= $row['quantity'],
            ];
        }

        return $result;
    }

    public function countFor(int $idUser): int
    {
        return array_sum(array_column($this->itemsFor($idUser), 'quantity'));
    }
}
