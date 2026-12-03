<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
// URL dasar mengikuti kategori yang sedang dibuka
$baseUrl = $category ? url_to('catalog.category', $category['slug']) : url_to('catalog');
?>

<section class="se-page-head se-page-head-sm">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb se-breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
                <li class="breadcrumb-item <?= $category ? '' : 'active' ?>">
                    <?php if ($category): ?><a href="<?= url_to('catalog') ?>">Katalog</a><?php else: ?>Katalog<?php endif; ?>
                </li>
                <?php if ($category): ?>
                    <li class="breadcrumb-item active"><?= esc($category['name']) ?></li>
                <?php endif; ?>
            </ol>
        </nav>
        <h1><?= esc($category['name'] ?? 'Semua Produk') ?></h1>
        <p><?= esc($category['description'] ?? 'Temukan produk yang kamu butuhkan dari seluruh kategori ShopEase.') ?></p>
    </div>
</section>

<section class="se-section pt-3">
    <div class="container">
        <!-- Filter kategori -->
        <div class="se-chips mb-3">
            <a class="se-chip <?= $category ? '' : 'active' ?>" href="<?= url_to('catalog') ?><?= $keyword !== '' ? '?q=' . urlencode($keyword) : '' ?>">Semua</a>
            <?php foreach ($categories as $c): ?>
                <a class="se-chip <?= ($category['id_category'] ?? null) === $c['id_category'] ? 'active' : '' ?>"
                   href="<?= url_to('catalog.category', $c['slug']) ?><?= $keyword !== '' ? '?q=' . urlencode($keyword) : '' ?>">
                    <?= esc($c['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Pencarian dan urutan -->
        <form class="se-toolbar" method="get" action="<?= $baseUrl ?>">
            <div class="se-toolbar-search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" class="form-control" value="<?= esc($keyword) ?>" placeholder="Cari nama produk" aria-label="Cari nama produk">
            </div>
            <select name="sort" class="form-select" aria-label="Urutkan" onchange="this.form.submit()">
                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Terbaru</option>
                <option value="bestseller" <?= $sort === 'bestseller' ? 'selected' : '' ?>>Terlaris</option>
                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Harga terendah</option>
                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Harga tertinggi</option>
            </select>
            <button type="submit" class="btn se-btn-primary">Cari</button>
        </form>

        <p class="se-result-info">
            <?= esc($total) ?> produk ditemukan<?= $keyword !== '' ? ' untuk "<strong>' . esc($keyword) . '</strong>"' : '' ?>
        </p>

        <?php if ($products === []): ?>
            <div class="se-empty">
                <i class="bi bi-search"></i>
                <h2>Produk tidak ditemukan</h2>
                <p>Coba kata kunci lain atau lihat semua kategori.</p>
                <a href="<?= url_to('catalog') ?>" class="btn se-btn-outline">Reset pencarian</a>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($products as $product): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <?= view('layouts/partials/product_card', ['product' => $product]) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?= view('layouts/partials/pagination', [
                'page'       => $page,
                'totalPages' => $totalPages,
                'baseUrl'    => $baseUrl,
                'query'      => ['q' => $keyword, 'sort' => $sort === 'newest' ? '' : $sort],
            ]) ?>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
