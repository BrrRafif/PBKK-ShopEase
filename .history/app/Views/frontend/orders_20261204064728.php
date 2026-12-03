<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-head se-page-head-sm">
    <div class="container">
        <h1>Pesanan Saya</h1>
        <p>Riwayat transaksi dan status pesananmu.</p>
    </div>
</section>

<section class="se-section pt-3">
    <div class="container">
        <?php if ($orders === []): ?>
            <div class="se-empty">
                <i class="bi bi-receipt"></i>
                <h2>Belum ada pesanan</h2>
                <a href="<?= url_to('catalog') ?>" class="btn se-btn-primary">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="d-grid gap-3">
                <?php foreach ($orders as $order): ?>
                    <a class="se-card se-order-row" href="<?= url_to('orders.detail', $order['order_number']) ?>">
                        <div>
                            <strong><?= esc($order['order_number']) ?></strong>
                            <small class="d-block text-muted"><?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?> · <?= esc($order['item_count']) ?> barang</small>
                        </div>
                        <div class="se-order-status">
                            <?= status_badge('order', $order['order_status']) ?>
                            <?= status_badge('payment', $order['payment_status']) ?>
                        </div>
                        <div class="se-order-total">
                            <?= rupiah($order['total']) ?>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
