<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="se-chips mb-3">
    <a class="se-chip <?= $status === '' ? 'active' : '' ?>" href="<?= url_to('admin.orders') ?>">Semua</a>
    <?php foreach (order_status_list() as $key => [$label]): ?>
        <a class="se-chip <?= $status === $key ? 'active' : '' ?>" href="<?= url_to('admin.orders') ?>?status=<?= $key ?>"><?= esc($label) ?></a>
    <?php endforeach; ?>
</div>

<div class="se-card p-0">
    <div class="table-responsive">
        <table class="table se-table align-middle mb-0">
            <thead>
                <tr><th>No. Pesanan</th><th>Tanggal</th><th>Pelanggan</th><th>Pesanan</th><th>Pembayaran</th><th class="text-end">Total</th><th></th></tr>
            </thead>
            <tbody>
                <?php if ($orders === []): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pesanan dengan status ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($order['order_number']) ?></td>
                        <td><?= esc(date('d M Y', strtotime($order['order_date']))) ?></td>
                        <td><?= esc($order['customer_name']) ?></td>
                        <td><?= status_badge('order', $order['order_status']) ?></td>
                        <td><?= status_badge('payment', $order['payment_status']) ?></td>
                        <td class="text-end"><?= rupiah($order['total']) ?></td>
                        <td class="text-end"><a href="<?= url_to('admin.orders.detail', $order['order_number']) ?>" class="btn btn-sm se-btn-outline">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
