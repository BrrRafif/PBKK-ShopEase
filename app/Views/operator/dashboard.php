<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row g-3 mb-3">
    <div class="col-sm-4">
        <div class="se-stat">
            <span class="se-stat-icon"><i class="bi bi-box-seam"></i></span>
            <div><small>Perlu dikirim</small><strong><?= esc($processing) ?></strong></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="se-stat">
            <span class="se-stat-icon"><i class="bi bi-truck"></i></span>
            <div><small>Dalam pengiriman</small><strong><?= esc($shipped) ?></strong></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="se-stat">
            <span class="se-stat-icon"><i class="bi bi-check2-circle"></i></span>
            <div><small>Selesai</small><strong><?= esc($completed) ?></strong></div>
        </div>
    </div>
</div>

<div class="se-card p-0">
    <div class="se-card-head">
        <h2>Antrean Pesanan</h2>
        <small class="text-muted">Pesanan yang pembayarannya sudah diverifikasi admin</small>
    </div>
    <div class="table-responsive">
        <table class="table se-table align-middle mb-0">
            <thead>
                <tr><th>No. Pesanan</th><th>Tanggal</th><th>Pelanggan</th><th class="text-center">Barang</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                <?php if ($orders === []): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada pesanan yang perlu diproses.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($order['order_number']) ?></td>
                        <td><?= esc(date('d M Y', strtotime($order['order_date']))) ?></td>
                        <td><?= esc($order['customer_name']) ?></td>
                        <td class="text-center"><?= esc($order['item_count']) ?></td>
                        <td><?= status_badge('order', $order['order_status']) ?></td>
                        <td class="text-end"><a href="<?= url_to('operator.orders.detail', $order['order_number']) ?>" class="btn btn-sm se-btn-outline">Proses</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
