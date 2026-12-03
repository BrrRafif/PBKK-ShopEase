<?php

namespace App\Models;

/**
 * Data sementara tabel `order_items`.
 * product_name dan price adalah snapshot saat transaksi (BR-004),
 * jadi bisa berbeda dari harga katalog saat ini.
 */
class OrderItemModel
{
    protected array $items = [
        ['id_order_item' => 1, 'id_order' => 1, 'id_product' => 1, 'product_name' => 'Wireless Headphone', 'price' => 279000, 'quantity' => 1],
        ['id_order_item' => 2, 'id_order' => 1, 'id_product' => 16, 'product_name' => 'Tumbler Stainless 500 ml', 'price' => 89000, 'quantity' => 2],
        ['id_order_item' => 3, 'id_order' => 2, 'id_product' => 5, 'product_name' => 'Mechanical Keyboard', 'price' => 549000, 'quantity' => 1],
        ['id_order_item' => 4, 'id_order' => 2, 'id_product' => 6, 'product_name' => 'Wireless Mouse', 'price' => 129000, 'quantity' => 1],
        ['id_order_item' => 5, 'id_order' => 3, 'id_product' => 11, 'product_name' => 'Smart Watch', 'price' => 450000, 'quantity' => 1],
        ['id_order_item' => 6, 'id_order' => 4, 'id_product' => 8, 'product_name' => 'Ransel Laptop 15 inci', 'price' => 389000, 'quantity' => 1],
        ['id_order_item' => 7, 'id_order' => 4, 'id_product' => 14, 'product_name' => 'Flashdisk 64 GB', 'price' => 79000, 'quantity' => 2],
        ['id_order_item' => 8, 'id_order' => 5, 'id_product' => 15, 'product_name' => 'Lampu Meja LED', 'price' => 165000, 'quantity' => 1],
        ['id_order_item' => 9, 'id_order' => 5, 'id_product' => 10, 'product_name' => 'Tote Bag Harian', 'price' => 119000, 'quantity' => 1],
        ['id_order_item' => 10, 'id_order' => 6, 'id_product' => 3, 'product_name' => 'Speaker Bluetooth Mini', 'price' => 189000, 'quantity' => 1],
    ];

    /**
     * Item milik satu pesanan. Subtotal = harga snapshot x jumlah (BR-005).
     */
    public function forOrder(int $idOrder): array
    {
        $rows = array_values(array_filter($this->items, static fn ($i) => $i['id_order'] === $idOrder));

        return array_map(static function ($item) {
            $item['subtotal'] = $item['price'] * $item['quantity'];

            return $item;
        }, $rows);
    }
}
