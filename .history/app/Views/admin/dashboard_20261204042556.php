<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
// Enam statistik sesuai HOL Praktikum 11
$stats = [
    ['Total Produk', esc($totalProducts), 'box', url_to('admin.products')],
    ['Total Customer', esc($totalCustomer), 'people', url_to('admin.customers')],
    ['Total Pesanan', esc($totalOrders), 'receipt', url_to('admin.orders')],
    ['Total Penjualan', rupiah($totalSales), 'cash-stack', url_to('admin.reports')],
    ['Pesanan Pending', esc($pending), 'hourglass-split', url_to('admin.orders') . '?status=pending_payment'],
    ['Menunggu Verifikasi', esc($waiting), 'patch-check', url_to('admin.payments')],
];
?>
<div class="row g-3 mb-3">
    <?php foreach ($stats as [$label, $value, $icon, $link]): ?>
        <div class="col-6 col-xl-4">
            <a class="se-stat" href="<?= $link ?>">
                <span class="se-stat-icon"><i class="bi bi-<?= $icon ?>"></i></span>
                <div><small><?= esc($label) ?></small><strong><?= $value ?></strong></div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="se-card p-0">
            <div class="se-card-head">
                <h2>Pesanan Terbaru</h2>
                <a href="<?= url_to('admin.orders') ?>">Semua pesanan</a>
            </div>
            <div class="table-responsive">
                <table class="table se-table align-middle mb-0">
                    <thead>
                        <tr><th>No. Pesanan</th><th>Pelanggan</th><th>Status</th><th class="text-end">Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><a href="<?= url_to('admin.orders.detail', $order['order_number']) ?>"><?= esc($order['order_number']) ?></a></td>
                                <td><?= esc($order['customer_name']) ?></td>
                                <td><?= status_badge('order', $order['order_status']) ?></td>
                                <td class="text-end"><?= rupiah($order['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="se-card p-4 mb-3">
            <h2 class="h6 mb-3">Status Pesanan</h2>
            <?php foreach (order_status_list() as $key => [$label, $tone]): ?>
                <div class="se-summary-row">
                    <span><?= status_badge('order', $key) ?></span>
                    <strong><?= esc($statusCounts[$key] ?? 0) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="se-card p-4">
            <h2 class="h6 mb-3">Stok Menipis</h2>
            <?php foreach ($lowStock as $product): ?>
                <div class="se-summary-row">
                    <a href="<?= url_to('admin.products.edit', $product['id_product']) ?>"><?= esc($product['name']) ?></a>
                    <span class="se-badge <?= $product['stock'] < 1 ? 'se-badge-danger' : 'se-badge-warning' ?>"><?= esc($product['stock']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
