<?php
/**
 * Menu sidebar admin dan operator. [route, label, ikon, pola url_is]
 * Operator hanya melihat menu pemenuhan pesanan sesuai hak aksesnya.
 */
$area = $area ?? 'admin';

$menu = $area === 'operator' ? [
    'Operator' => [
        ['operator.dashboard', 'Antrean Pesanan', 'box-seam', 'operator*'],
    ],
] : [
    'Utama' => [
        ['admin.dashboard', 'Dashboard', 'grid-1x2', 'admin'],
    ],
    'Katalog' => [
        ['admin.categories', 'Kategori', 'tags', 'admin/categories*'],
        ['admin.products', 'Produk', 'box', 'admin/products*'],
    ],
    'Transaksi' => [
        ['admin.orders', 'Pesanan', 'receipt', 'admin/orders*'],
        ['admin.payments', 'Pembayaran', 'credit-card', 'admin/payments*'],
    ],
    'Lainnya' => [
        ['admin.customers', 'Pelanggan', 'people', 'admin/customers*'],
        ['admin.reports', 'Laporan', 'bar-chart-line', 'admin/reports*'],
    ],
];
?>
<div class="se-sidebar-brand">
    <span class="se-brand-mark"><i class="bi bi-bag-check-fill"></i></span>
    <span>ShopEase <small><?= $area === 'operator' ? 'Operator' : 'Admin' ?></small></span>
</div>

<nav class="se-sidebar-nav">
    <?php foreach ($menu as $group => $links): ?>
        <span class="se-sidebar-group"><?= esc($group) ?></span>
        <?php foreach ($links as [$route, $label, $icon, $pattern]): ?>
            <a href="<?= url_to($route) ?>" class="<?= url_is($pattern) ? 'active' : '' ?>">
                <i class="bi bi-<?= $icon ?>"></i> <?= esc($label) ?>
            </a>
        <?php endforeach; ?>
    <?php endforeach; ?>
</nav>
