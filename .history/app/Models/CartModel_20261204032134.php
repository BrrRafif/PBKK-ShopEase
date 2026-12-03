<?php

namespace App\Models;

/**
 * Data sementara tabel `carts` (HOL Praktikum 8).
 * Satu customer memiliki satu keranjang aktif.
 */
class CartModel
{
    protected array $carts = [
        ['id_cart' => 1, 'id_user' => 3, 'created_at' => '2026-12-01 09:00:00', 'updated_at' => '2026-12-03 20:15:00'],
    ];

    public function findByUser(int $idUser): ?array
    {
        foreach ($this->carts as $cart) {
            if ($cart['id_user'] === $idUser) {
                return $cart;
            }
        }

        return null;
    }
}
