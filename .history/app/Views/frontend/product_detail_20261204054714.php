<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $outOfStock = $product['stock'] < 1; ?>

<section class="se-section pt-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb se-breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= url_to('catalog.category', $product['category_slug']) ?>"><?= esc($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active"><?= esc($product['name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5">
            <div class="col-lg-6">
                <div class="se-detail-image se-tile">
                    <?php if (! empty($product['image'])): ?>
                        <img src="<?= esc(product_image_url($product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>" loading="lazy">                    <?php else: ?>
                        <i class="bi bi-<?= esc($product['icon'], 'attr') ?>" aria-hidden="true"></i>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <span class="se-product-category"><?= esc($product['category_name']) ?></span>
                <h1 class="se-detail-title"><?= esc($product['name']) ?></h1>
                <p class="se-detail-meta"><?= esc($product['sold']) ?> terjual</p>

                <div class="se-detail-price"><?= rupiah($product['price']) ?></div>

                <p class="se-detail-stock <?= $outOfStock ? 'is-empty' : '' ?>">
                    <i class="bi bi-<?= $outOfStock ? 'x-circle' : 'check-circle' ?>"></i>
                    <?= $outOfStock ? 'Stok habis' : 'Stok tersedia: ' . esc($product['stock']) ?>
                </p>

                <p class="se-detail-desc"><?= esc($product['description']) ?></p>

                <form class="se-buy-box" action="<?= url_to('cart') ?>" method="get">
                    <label for="quantity" class="form-label">Jumlah</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <input type="number" id="quantity" name="quantity" class="form-control se-qty"
                               value="1" min="1" max="<?= max(1, (int) $product['stock']) ?>" <?= $outOfStock ? 'disabled' : '' ?>>
                        <button type="submit" class="btn se-btn-cta flex-grow-1" <?= $outOfStock ? 'disabled' : '' ?>>
                            <i class="bi bi-bag-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                    <small class="text-muted d-block mt-2">Keranjang tersimpan di akun setelah kamu masuk.</small>
                </form>
            </div>
        </div>
    </div>
</section>

<?php if ($related !== []): ?>
    <section class="se-section pt-0">
        <div class="container">
            <div class="se-section-head">
                <h2>Produk Serupa</h2>
                <a href="<?= url_to('catalog.category', $product['category_slug']) ?>">Lihat kategori <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3">
                <?php foreach ($related as $item): ?>
                    <div class="col-6 col-lg-3">
                        <?= view('layouts/partials/product_card', ['product' => $item]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?= $this->endSection() ?>
