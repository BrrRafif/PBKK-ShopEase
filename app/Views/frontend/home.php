<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Banner promosi -->
<section class="se-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="se-eyebrow"><i class="bi bi-truck"></i> Ongkir flat <?= rupiah(\App\Models\OrderModel::SHIPPING_COST) ?> ke seluruh Jawa</span>
                <h1 class="se-hero-title">Belanja kebutuhan harian, <span>tanpa ribet.</span></h1>
                <p class="se-hero-text">Pilih produk dari katalog, bayar dengan transfer bank, lalu pantau status pesanan sampai paket tiba di rumah.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= url_to('catalog') ?>" class="btn se-btn-cta btn-lg">Mulai Belanja</a>
                    <a href="<?= url_to('catalog') ?>?sort=bestseller" class="btn se-btn-outline btn-lg">Lihat Terlaris</a>
                </div>
                <ul class="se-hero-points">
                    <li><i class="bi bi-shield-check"></i> Pembayaran diverifikasi admin</li>
                    <li><i class="bi bi-box-seam"></i> Nomor resi di setiap pesanan</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="se-hero-art" aria-hidden="true">
                    <div class="se-hero-tile se-tile"><i class="bi bi-headphones"></i></div>
                    <div class="se-hero-tile se-tile"><i class="bi bi-smartwatch"></i></div>
                    <div class="se-hero-tile se-tile"><i class="bi bi-handbag"></i></div>
                    <div class="se-hero-tile se-tile"><i class="bi bi-lamp"></i></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori -->
<section class="se-section">
    <div class="container">
        <div class="se-section-head">
            <h2>Belanja per Kategori</h2>
            <a href="<?= url_to('catalog') ?>">Semua kategori <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $category): ?>
                <div class="col-6 col-lg-3">
                    <a class="se-category-card" href="<?= url_to('catalog.category', $category['slug']) ?>">
                        <span class="se-category-icon">
                            <i class="bi bi-<?= esc($category['icon'], 'attr') ?>"></i>
                        </span>
                        <span>
                            <strong><?= esc($category['name']) ?></strong>
                            <small><?= esc($category['total']) ?> produk</small>
                        </span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk terbaru -->
<section class="se-section pt-0">
    <div class="container">
        <div class="se-section-head">
            <h2>Produk Terbaru</h2>
            <a href="<?= url_to('catalog') ?>">Lihat katalog <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            <?php foreach ($latest as $product): ?>
                <div class="col-6 col-lg-3">
                    <?= view('layouts/partials/product_card', ['product' => $product]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk terlaris -->
<section class="se-section pt-0">
    <div class="container">
        <div class="se-section-head">
            <h2>Paling Banyak Dibeli</h2>
            <a href="<?= url_to('catalog') ?>?sort=bestseller">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            <?php foreach ($bestSellers as $product): ?>
                <div class="col-6 col-lg-3">
                    <?= view('layouts/partials/product_card', ['product' => $product]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Cara belanja -->
<section class="se-section pt-0">
    <div class="container">
        <div class="se-steps">
            <div class="se-step"><span>1</span><div><strong>Pilih produk</strong><p>Cari atau saring katalog, lalu masukkan ke keranjang.</p></div></div>
            <div class="se-step"><span>2</span><div><strong>Checkout</strong><p>Pilih alamat pengiriman dan periksa total belanja.</p></div></div>
            <div class="se-step"><span>3</span><div><strong>Unggah bukti</strong><p>Transfer, lalu unggah bukti pembayaran di halaman pesanan.</p></div></div>
            <div class="se-step"><span>4</span><div><strong>Terima paket</strong><p>Pantau status dan nomor resi sampai pesanan selesai.</p></div></div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
