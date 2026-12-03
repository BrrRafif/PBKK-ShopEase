<?php
    $outOfStock = $product['stock'] < 1;
?>

<a class="se-product-card" href="<?= url_to('product.detail', $product['slug']) ?>">
    <div class="se-thumb se-tile">
        <?php if (! empty($product['image'])): ?>
            <img src="<?= esc(product_image_url($product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>" loading="lazy">        <?php else: ?>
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
