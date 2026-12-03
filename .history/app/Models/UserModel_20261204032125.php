<?php

namespace App\Models;

/**
 * Data sementara tabel `users`.
 * Kolom mengikuti HOL Authentication: id_user, name, email, password,
 * role, phone, address, created_at, updated_at. Kolom password belum
 * diisi karena proses login dibuat pada pertemuan Authentication.
 */
class UserModel
{
    /**
     * Customer contoh untuk halaman keranjang, checkout, dan pesanan.
     * Pada pertemuan Authentication diganti session('user_id').
     */
    public const DEMO_CUSTOMER_ID = 3;

    protected array $users = [
        ['id_user' => 1, 'name' => 'Admin ShopEase', 'email' => 'admin@shopease.test', 'role' => 'admin', 'phone' => '081200000001', 'address' => 'Kantor ShopEase, Surabaya', 'created_at' => '2026-08-01 08:00:00', 'updated_at' => '2026-08-01 08:00:00'],
        ['id_user' => 2, 'name' => 'Operator Gudang', 'email' => 'operator@shopease.test', 'role' => 'operator', 'phone' => '081200000002', 'address' => 'Gudang ShopEase, Surabaya', 'created_at' => '2026-08-01 08:00:00', 'updated_at' => '2026-08-01 08:00:00'],
        ['id_user' => 3, 'name' => 'Rina Lestari', 'email' => 'rina@shopease.test', 'role' => 'customer', 'phone' => '081311112222', 'address' => 'Jl. Melati No. 12, Surakarta', 'created_at' => '2026-09-14 10:21:00', 'updated_at' => '2026-09-14 10:21:00'],
        ['id_user' => 4, 'name' => 'Bima Pratama', 'email' => 'bima@shopease.test', 'role' => 'customer', 'phone' => '085733334444', 'address' => 'Jl. Kenanga No. 4, Yogyakarta', 'created_at' => '2026-10-03 19:02:00', 'updated_at' => '2026-10-03 19:02:00'],
        ['id_user' => 5, 'name' => 'Sari Wulandari', 'email' => 'sari@shopease.test', 'role' => 'customer', 'phone' => '087855556666', 'address' => 'Jl. Anggrek No. 9, Semarang', 'created_at' => '2026-11-19 07:45:00', 'updated_at' => '2026-11-19 07:45:00'],
    ];

    public function findAll(): array
    {
        return $this->users;
    }

    public function find(int $id): ?array
    {
        foreach ($this->users as $user) {
            if ($user['id_user'] === $id) {
                return $user;
            }
        }

        return null;
    }

    public function customers(): array
    {
        return array_values(array_filter($this->users, static fn ($u) => $u['role'] === 'customer'));
    }
}
