<?php
/**
 * Kartu produk yang dipakai di beranda, katalog, dan produk serupa.
 * Dipanggil dengan view('layouts/partials/product_card', ['product' => $p]).
 */
$outOfStock = $product['stock'] < 1;
?>
<a class="se-product-card" href="<?= url_to('product.detail', $product['slug']) ?>">
    <div class="se-thumb se-tile">
        <?php if (! empty($product['image'])): ?>
            <img src="<?= base_url('uploads/products/' . $product['image']) ?>" alt="<?= esc($product['name'], 'attr') ?>">
        <?php else: ?>
            <i class="bi bi-<?= esc($product['icon'], 'attr') ?>" aria-hidden="true"></i>
        <?php endif; ?>

        <?php if ($outOfStock): ?>
            <span class="se-thumb-tag se-thumb-tag-muted">Stok habis</span>
        <?php elseif ($product['sold'] >= 100): ?>
            <span class="se-thumb-tag">Terlaris</span>
        <?php endif; ?>
    </div>
    <div class="se-product-body">
        <span class="se-product-category"><?= esc($product['category_name']) ?></span>
        <h3 class="se-product-name"><?= esc($product['name']) ?></h3>
        <div class="se-product-foot">
            <span class="se-price"><?= rupiah($product['price']) ?></span>
            <span class="se-sold"><?= esc($product['sold']) ?> terjual</span>
        </div>
    </div>
</a>
