<?php

namespace App\Models;

/**
 * Data sementara tabel `addresses` (PRD bagian 11).
 * Satu user dapat menyimpan beberapa alamat.
 */
class AddressModel
{
    protected array $addresses = [
        ['id_address' => 1, 'id_user' => 3, 'recipient_name' => 'Rina Lestari', 'phone' => '081311112222', 'address' => 'Jl. Melati No. 12, RT 03/RW 05', 'city' => 'Surakarta', 'province' => 'Jawa Tengah', 'postal_code' => '57126', 'is_default' => 1],
        ['id_address' => 2, 'id_user' => 3, 'recipient_name' => 'Rina Lestari', 'phone' => '081311112222', 'address' => 'Jl. Slamet Riyadi No. 210, Lt. 3', 'city' => 'Surakarta', 'province' => 'Jawa Tengah', 'postal_code' => '57131', 'is_default' => 0],
        ['id_address' => 3, 'id_user' => 4, 'recipient_name' => 'Bima Pratama', 'phone' => '085733334444', 'address' => 'Jl. Kenanga No. 4', 'city' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'postal_code' => '55221', 'is_default' => 1],
        ['id_address' => 4, 'id_user' => 5, 'recipient_name' => 'Sari Wulandari', 'phone' => '087855556666', 'address' => 'Jl. Anggrek No. 9', 'city' => 'Semarang', 'province' => 'Jawa Tengah', 'postal_code' => '50241', 'is_default' => 1],
    ];

    public function find(int $id): ?array
    {
        foreach ($this->addresses as $address) {
            if ($address['id_address'] === $id) {
                return $address;
            }
        }

        return null;
    }

    public function forUser(int $idUser): array
    {
        return array_values(array_filter($this->addresses, static fn ($a) => $a['id_user'] === $idUser));
    }

    /**
     * Alamat dalam satu baris untuk ditampilkan.
     */
    public static function format(?array $address): string
    {
        if ($address === null) {
            return '-';
        }

        return sprintf('%s (%s), %s, %s, %s %s', $address['recipient_name'], $address['phone'], $address['address'], $address['city'], $address['province'], $address['postal_code']);
    }
}
