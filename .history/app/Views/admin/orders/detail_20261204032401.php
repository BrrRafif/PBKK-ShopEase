<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
// Halaman ini dipakai admin dan operator. Operator tidak memverifikasi pembayaran (BR-007).
$isOperator = ($area ?? 'admin') === 'operator';
?>

<a href="<?= $isOperator ? url_to('operator.dashboard') : url_to('admin.orders') ?>" class="se-link-back"><i class="bi bi-arrow-left"></i> Kembali ke daftar pesanan</a>

<div class="se-detail-head">
    <div>
        <h2 class="h4 mb-1"><?= esc($order['order_number']) ?></h2>
        <span class="text-muted"><?= esc($order['customer_name']) ?> · <?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?></span>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?= status_badge('order', $order['order_status']) ?>
        <?= status_badge('payment', $order['payment_status']) ?>
    </div>
</div>

<div class="se-card p-4 mb-3">
    <?= view('layouts/partials/order_timeline', ['order' => $order]) ?>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="se-card p-0 mb-3">
            <?= view('layouts/partials/order_items', ['order' => $order]) ?>
        </div>
        <div class="se-card p-4">
            <h3 class="h6 text-uppercase text-muted mb-2">Alamat Pengiriman</h3>
            <p class="mb-0"><?= esc($order['address']) ?></p>
                    <?php if (! empty($order['notes'])): ?>
                        <p class="mb-0 mt-2 text-muted"><i class="bi bi-chat-left-text"></i> <?= esc($order['notes']) ?></p>
                    <?php endif; ?>
        </div>
    </div>

    <div class="col-xl-4">
        <!-- Verifikasi pembayaran -->
        <div class="se-card p-4 mb-3">
            <h3 class="h6 text-uppercase text-muted mb-3">Pembayaran</h3>
            <p class="mb-1">Metode: <strong><?= esc($order['payment_method']) ?></strong></p>
            <p class="mb-3">Jumlah: <strong><?= rupiah($order['total']) ?></strong></p>

            <?php if ($order['payment_status'] === 'submitted' && $isOperator): ?>
                <p class="mb-0 text-muted">Menunggu verifikasi admin.</p>
            <?php elseif ($order['payment_status'] === 'submitted'): ?>
                <div class="se-proof mb-3"><i class="bi bi-image"></i><span><?= esc($order['payment']['proof_file']) ?></span></div>
                <form action="<?= site_url('admin/payments/verify/' . $order['payment']['id_payment']) ?>" method="post" onsubmit="return false;">
                    <?= csrf_field() ?>
                    <textarea class="form-control mb-2" name="note" rows="2" placeholder="Alasan jika ditolak"></textarea>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="approve" class="btn se-btn-primary flex-fill"><i class="bi bi-check-lg"></i> Terima</button>
                        <button type="submit" name="action" value="reject" class="btn se-btn-danger flex-fill"><i class="bi bi-x-lg"></i> Tolak</button>
                    </div>
                </form>
            <?php else: ?>
                <p class="mb-0 text-muted"><?= $order['payment_status'] === 'verified' ? 'Pembayaran sudah diverifikasi.' : 'Belum ada bukti pembayaran.' ?></p>
            <?php endif; ?>
        </div>

        <!-- Pengiriman -->
        <div class="se-card p-4">
            <h3 class="h6 text-uppercase text-muted mb-3">Pengiriman</h3>
            <?php if ($order['shipment']): ?>
                <p class="mb-1">Kurir: <strong><?= esc($order['shipment']['courier']) ?></strong></p>
                <p class="mb-2">No. resi: <strong><?= esc($order['shipment']['tracking_number']) ?></strong></p>
                <?= status_badge('shipment', $order['shipment']['shipment_status']) ?>
            <?php elseif ($order['order_status'] === 'processing'): ?>
                <form action="<?= site_url(($isOperator ? 'operator' : 'admin') . '/shipments/store') ?>" method="post" onsubmit="return false;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_order" value="<?= esc($order['id_order'], 'attr') ?>">
                    <label for="courier" class="form-label">Kurir</label>
                    <select id="courier" name="courier" class="form-select mb-2">
                        <option>JNE REG</option>
                        <option>J&amp;T Express</option>
                        <option>SiCepat BEST</option>
                    </select>
                    <label for="tracking_number" class="form-label">Nomor resi</label>
                    <input type="text" id="tracking_number" name="tracking_number" class="form-control mb-3" placeholder="Contoh: JNE0123456789">
                    <button type="submit" class="btn se-btn-primary w-100"><i class="bi bi-truck"></i> Kirim Pesanan</button>
                </form>
            <?php else: ?>
                <p class="mb-0 text-muted">Form pengiriman muncul setelah pembayaran diterima.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
