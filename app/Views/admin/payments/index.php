<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<p class="text-muted">Pesanan yang bukti pembayarannya sudah diunggah dan menunggu pemeriksaan.</p>

<?php if ($orders === []): ?>
    <div class="se-empty">
        <i class="bi bi-check2-circle"></i>
        <h2>Semua pembayaran sudah diperiksa</h2>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($orders as $order): ?>
            <div class="col-md-6 col-xl-4">
                <div class="se-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <strong><?= esc($order['order_number']) ?></strong>
                        <?= status_badge('payment', $order['payment_status']) ?>
                    </div>
                    <p class="mb-1"><?= esc($order['customer_name']) ?></p>
                    <p class="text-muted small mb-3"><?= esc($order['payment_method']) ?> · <?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?></p>
                    <div class="se-proof mb-3"><i class="bi bi-image"></i><span><?= esc($order['payment']['proof_file']) ?></span></div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><?= rupiah($order['total']) ?></span>
                        <a href="<?= url_to('admin.orders.detail', $order['order_number']) ?>" class="btn btn-sm se-btn-primary">Periksa</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
