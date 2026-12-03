<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-section pt-4">
    <div class="container">
        <a href="<?= url_to('orders') ?>" class="se-link-back"><i class="bi bi-arrow-left"></i> Pesanan Saya</a>

        <div class="se-detail-head">
            <div>
                <h1 class="h3 mb-1"><?= esc($order['order_number']) ?></h1>
                <span class="text-muted"><?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?></span>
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
            <div class="col-lg-8">
                <div class="se-card p-0 mb-3">
                    <?= view('layouts/partials/order_items', ['order' => $order]) ?>
                </div>

                <div class="se-card p-4">
                    <h2 class="h6 text-uppercase text-muted mb-2">Alamat Pengiriman</h2>
                    <p class="mb-0"><?= esc($order['address']) ?></p>
                    <?php if (! empty($order['notes'])): ?>
                        <p class="mb-0 mt-2 text-muted"><i class="bi bi-chat-left-text"></i> <?= esc($order['notes']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="se-card p-4 mb-3">
                    <h2 class="h6 text-uppercase text-muted mb-3">Pembayaran</h2>
                    <p class="mb-1">Metode: <strong><?= esc($order['payment_method']) ?></strong></p>
                    <p class="mb-3">Jumlah: <strong><?= rupiah($order['total']) ?></strong></p>

                    <?php if (in_array($order['payment_status'], ['unpaid', 'rejected'], true) && $order['order_status'] !== 'cancelled'): ?>
                        <div class="se-bank mb-3">
                            <small>Transfer ke</small>
                            <strong>BCA 123 456 7890</strong>
                            <small>a.n. ShopEase Indonesia</small>
                        </div>
                        <form action="<?= site_url('payment/upload') ?>" method="post" enctype="multipart/form-data" onsubmit="return false;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="order_number" value="<?= esc($order['order_number'], 'attr') ?>">
                            <label for="proof" class="form-label">Bukti pembayaran</label>
                            <input type="file" id="proof" name="proof" class="form-control mb-2" accept="image/jpeg,image/png,image/webp" required>
                            <small class="text-muted d-block mb-2">JPG, PNG, atau WEBP, maksimal 2 MB.</small>
                            <button type="submit" class="btn se-btn-cta w-100">Unggah Bukti</button>
                        </form>
                    <?php elseif ($order['payment_status'] === 'submitted'): ?>
                        <p class="mb-0 text-muted">Bukti pembayaran sedang diperiksa admin.</p>
                    <?php elseif ($order['payment_status'] === 'verified'): ?>
                        <p class="mb-0 text-muted"><i class="bi bi-check-circle text-success"></i> Pembayaran sudah diterima.</p>
                    <?php endif; ?>
                </div>

                <div class="se-card p-4">
                    <h2 class="h6 text-uppercase text-muted mb-3">Pengiriman</h2>
                    <?php if ($order['shipment']): ?>
                        <p class="mb-1">Kurir: <strong><?= esc($order['shipment']['courier']) ?></strong></p>
                        <p class="mb-2">No. resi: <strong><?= esc($order['shipment']['tracking_number']) ?></strong></p>
                        <?= status_badge('shipment', $order['shipment']['shipment_status']) ?>
                    <?php else: ?>
                        <p class="mb-0 text-muted">Nomor resi muncul setelah paket dikirim.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
