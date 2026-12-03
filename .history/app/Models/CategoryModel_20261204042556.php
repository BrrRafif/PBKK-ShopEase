<?php

namespace App\Models;

/**
 * Data kategori sementara dalam bentuk array.
 * Pada pertemuan CRUD database, class ini diubah menjadi turunan
 * CodeIgniter\Model yang membaca tabel `categories`. Nama method
 * dipertahankan agar controller dan view tidak perlu diubah.
 */
class CategoryModel
{
    protected array $categories = [
        [
            'id_category' => 1,
            'name'        => 'Elektronik',
            'slug'        => 'elektronik',
            'description' => 'Perangkat audio, aksesori komputer, dan gawai harian.',
            'icon'        => 'cpu',
            'is_active'   => 1,
        ],
        [
            'id_category' => 2,
            'name'        => 'Fashion',
            'slug'        => 'fashion',
            'description' => 'Tas, dompet, dan pelengkap gaya sehari-hari.',
            'icon'        => 'bag-heart',
            'is_active'   => 1,
        ],
        [
            'id_category' => 3,
            'name'        => 'Aksesoris',
            'slug'        => 'aksesoris',
            'description' => 'Jam, kacamata, dan barang kecil yang praktis.',
            'icon'        => 'smartwatch',
            'is_active'   => 1,
        ],
        [
            'id_category' => 4,
            'name'        => 'Rumah Tangga',
            'slug'        => 'rumah-tangga',
            'description' => 'Perlengkapan meja kerja, dapur, dan kamar.',
            'icon'        => 'house-heart',
            'is_active'   => 1,
        ],
    ];

    public function findAll(): array
    {
        return $this->categories;
    }

    public function findActive(): array
    {
        return array_values(array_filter($this->categories, static fn ($c) => (int) $c['is_active'] === 1));
    }

    public function find(int $id): ?array
    {
        foreach ($this->categories as $category) {
            if ($category['id_category'] === $id) {
                return $category;
            }
        }

        return null;
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->categories as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }
}
