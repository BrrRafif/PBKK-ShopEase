<?php

namespace App\Models;

class ProductModel
{
    protected array $products = [
        // Elektronik
        ['id_product' => 1, 'id_category' => 1, 'name' => 'Wireless Headphone', 'slug' => 'wireless-headphone', 'description' => 'Headphone Bluetooth 5.3 dengan bantalan busa lembut, peredam bising pasif, dan baterai hingga 30 jam pemakaian.', 'price' => 299000, 'stock' => 20, 'sold' => 120, 'icon' => 'headphones', 
        'image' => 'https://plus.unsplash.com/premium_photo-1679513691474-73102089c117?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-11-02'],
        ['id_product' => 2, 'id_category' => 1, 'name' => 'Earbuds TWS Pro', 'slug' => 'earbuds-tws-pro', 'description' => 'Earbuds nirkabel dengan casing pengisi daya, mode transparan, dan tahan percikan air.', 'price' => 249000, 'stock' => 32, 'sold' => 154, 'icon' => 'earbuds', 'image' => 'https://images.unsplash.com/photo-1655560378428-7605bda51749?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-11-20'],
        ['id_product' => 3, 'id_category' => 1, 'name' => 'Speaker Bluetooth Mini', 'slug' => 'speaker-bluetooth-mini', 'description' => 'Speaker ringkas dengan suara bass yang padat, cocok untuk meja kerja maupun piknik.', 'price' => 189000, 'stock' => 35, 'sold' => 98, 'icon' => 'speaker', 
        'image' => 'https://plus.unsplash.com/premium_photo-1777833011676-7653f0cd0b0a?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-10-15'],
        ['id_product' => 4, 'id_category' => 1, 'name' => 'Power Bank', 'slug' => 'power-bank-10000-mah', 'description' => 'Power bank tipis dengan dua port USB-C dan pengisian cepat 20W.', 'price' => 159000, 'stock' => 40, 'sold' => 140, 'icon' => 'battery-charging', 
        'image' => 'https://images.unsplash.com/photo-1706275400998-7fc21c8cd8ed?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-10-01'],
        ['id_product' => 5, 'id_category' => 1, 'name' => 'Mechanical Keyboard', 'slug' => 'mechanical-keyboard', 'description' => 'Keyboard mekanik 75% dengan switch hot-swap dan lampu latar putih.', 'price' => 549000, 'stock' => 8, 'sold' => 45, 'icon' => 'keyboard', 
        'image' => 'https://images.unsplash.com/photo-1760708551859-6559dc9640b8?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-11-25'],
        ['id_product' => 6, 'id_category' => 1, 'name' => 'Wireless Mouse', 'slug' => 'wireless-mouse', 'description' => 'Mouse senyap dengan sensor presisi dan baterai tahan berbulan-bulan.', 'price' => 129000, 'stock' => 50, 'sold' => 76, 'icon' => 'mouse', 
        'image' => 'https://images.unsplash.com/photo-1658070429465-848c0796abf3?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-09-18'],

        // Fashion
        ['id_product' => 7, 'id_category' => 2, 'name' => 'Tas Selempang', 'slug' => 'tas-selempang-kanvas', 'description' => 'Tas selempang berbahan kanvas tebal dengan tiga kantong dan tali yang bisa diatur.', 'price' => 175000, 'stock' => 18, 'sold' => 64, 'icon' => 'bag', 
        'image' => 'https://images.unsplash.com/photo-1676282040077-5066f96c0745?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-11-10'],
        ['id_product' => 8, 'id_category' => 2, 'name' => 'Clutch', 'slug' => 'ransel-laptop-15-inci', 'description' => 'Ransel anti air dengan kompartemen laptop berbantalan dan port USB.', 'price' => 389000, 'stock' => 12, 'sold' => 51, 'icon' => 'backpack', 
        'image' => 'https://images.unsplash.com/photo-1777892505691-9da582ddc715?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-10-22'],
        ['id_product' => 9, 'id_category' => 2, 'name' => 'Dompet Kulit', 'slug' => 'dompet-kulit-lipat', 'description' => 'Dompet kulit sapi asli dengan delapan slot kartu dan kantong koin.', 'price' => 145000, 'stock' => 25, 'sold' => 39, 'icon' => 'wallet2', 
        'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-09-30'],
        ['id_product' => 10, 'id_category' => 2, 'name' => 'Tote Bag', 'slug' => 'tote-bag-harian', 'description' => 'Tote bag lapang dengan resleting atas, cukup untuk laptop 13 inci.', 'price' => 119000, 'stock' => 30, 'sold' => 88, 'icon' => 'handbag', 
        'image' => 'https://images.unsplash.com/photo-1578237493287-8d4d2b03591a?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-11-28'],

        // Aksesoris
        ['id_product' => 11, 'id_category' => 3, 'name' => 'Smart Watch', 'slug' => 'smart-watch', 'description' => 'Jam pintar dengan pemantau detak jantung, langkah, dan notifikasi ponsel.', 'price' => 450000, 'stock' => 10, 'sold' => 87, 'icon' => 'smartwatch', 
        'image' => 'https://images.unsplash.com/photo-1660844817855-3ecc7ef21f12?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-11-15'],
        ['id_product' => 12, 'id_category' => 3, 'name' => 'Antiradiation glasses', 'slug' => 'kacamata-anti-radiasi', 'description' => 'Kacamata dengan lensa blue light filter untuk kerja lama di depan layar.', 'price' => 99000, 'stock' => 0, 'sold' => 70, 'icon' => 'eyeglasses', 
        'image' => 'https://images.unsplash.com/photo-1556306510-31ca015374b0?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-10-05'],
        ['id_product' => 13, 'id_category' => 3, 'name' => 'Sunglasses Polarized', 'slug' => 'sunglasses-polarized', 'description' => 'Kacamata hitam dengan lensa polarized dan perlindungan UV400.', 'price' => 135000, 'stock' => 14, 'sold' => 33, 'icon' => 'sunglasses', 
        'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-09-12'],
        ['id_product' => 14, 'id_category' => 3, 'name' => 'Flashdisk 64 GB', 'slug' => 'flashdisk-64-gb', 'description' => 'Flashdisk USB 3.2 berbodi logam dengan kecepatan baca hingga 150 MB/s.', 'price' => 79000, 'stock' => 60, 'sold' => 112, 'icon' => 'usb-drive', 
        'image' => 'https://images.unsplash.com/photo-1691318531721-5603e3c3a8a9?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-08-28'],

        // Rumah Tangga
        ['id_product' => 15, 'id_category' => 4, 'name' => 'Lampu Meja LED', 'slug' => 'lampu-meja-led', 'description' => 'Lampu meja dengan tiga suhu warna, lengan fleksibel, dan pengisian USB.', 'price' => 165000, 'stock' => 22, 'sold' => 58, 'icon' => 'lamp', 
        'image' => 'https://images.unsplash.com/photo-1731762524352-b5663f83a830?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-11-05'],
        ['id_product' => 16, 'id_category' => 4, 'name' => 'Tumbler Stainless', 'slug' => 'tumbler-stainless-500-ml', 'description' => 'Tumbler dua lapis yang menjaga minuman tetap dingin 24 jam dan panas 12 jam.', 'price' => 89000, 'stock' => 45, 'sold' => 130, 'icon' => 'cup-straw', 
        'image' => 'https://images.unsplash.com/photo-1679310289576-8e1b68b808ba?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-10-11'],
        ['id_product' => 17, 'id_category' => 4, 'name' => '1 Set Gelas Keramik', 'slug' => 'set-gelas-keramik', 'description' => 'Empat gelas keramik glasir matte, aman untuk microwave dan mesin cuci piring.', 'price' => 129000, 'stock' => 16, 'sold' => 29, 'icon' => 'cup-hot', 
        'image' => 'https://plus.unsplash.com/premium_photo-1677458719640-57bdac7b1a39?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'active', 'created_at' => '2026-11-30'],
        ['id_product' => 18, 'id_category' => 4, 'name' => 'Kipas Angin Portable', 'slug' => 'kipas-angin-portable', 'description' => 'Kipas genggam tiga kecepatan. Sementara tidak dijual karena menunggu stok baru.', 'price' => 69000, 'stock' => 0, 'sold' => 41, 'icon' => 'fan', 
        'image' => 'https://plus.unsplash.com/premium_photo-1752929587329-4cb507a964f8?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', 'status' => 'inactive', 'created_at' => '2026-07-20'],
    ];

    public function findAll(): array
    {
        return array_map(fn ($p) => $this->withCategory($p), $this->products);
    }

    public function find(int $id): ?array
    {
        foreach ($this->products as $product) {
            if ($product['id_product'] === $id) {
                return $this->withCategory($product);
            }
        }

        return null;
    }

    public function findActive(): array
    {
        return array_values(array_filter(
            $this->findAll(),
            static fn ($p) => $p['status'] === 'active' && (int) $p['category_active'] === 1
        ));
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->findActive() as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    public function search(?string $keyword = null, ?int $idCategory = null, string $sort = 'newest'): array
    {
        $products = $this->findActive();

        if ($keyword !== null && $keyword !== '') {
            $products = array_filter($products, static fn ($p) => stripos($p['name'], $keyword) !== false);
        }

        if ($idCategory !== null) {
            $products = array_filter($products, static fn ($p) => $p['id_category'] === $idCategory);
        }

        $products = array_values($products);

        usort($products, match ($sort) {
            'price_asc'  => static fn ($a, $b) => $a['price'] <=> $b['price'],
            'price_desc' => static fn ($a, $b) => $b['price'] <=> $a['price'],
            'bestseller' => static fn ($a, $b) => $b['sold'] <=> $a['sold'],
            default      => static fn ($a, $b) => strcmp($b['created_at'], $a['created_at']),
        });

        return $products;
    }

    public function latest(int $limit = 4): array
    {
        return array_slice($this->search(sort: 'newest'), 0, $limit);
    }

    public function bestSellers(int $limit = 4): array
    {
        return array_slice($this->search(sort: 'bestseller'), 0, $limit);
    }

    public function related(array $product, int $limit = 4): array
    {
        $same = array_filter(
            $this->search(idCategory: $product['id_category']),
            static fn ($p) => $p['id_product'] !== $product['id_product']
        );

        return array_slice(array_values($same), 0, $limit);
    }

    public function countByCategory(): array
    {
        $counts = [];

        foreach ($this->findActive() as $product) {
            $counts[$product['id_category']] = ($counts[$product['id_category']] ?? 0) + 1;
        }

        return $counts;
    }

    public function lowStock(int $limit = 10): array
    {
        return array_values(array_filter($this->findAll(), static fn ($p) => $p['stock'] <= $limit));
    }

    protected function withCategory(array $product): array
    {
        $category = (new CategoryModel())->find($product['id_category']);

        $product['category_name']   = $category['name'] ?? '-';
        $product['category_slug']   = $category['slug'] ?? '';
        $product['category_active'] = $category['is_active'] ?? 0;

        return $product;
    }
}
