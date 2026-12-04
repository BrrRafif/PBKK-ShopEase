<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="se-card p-0">
    <div class="table-responsive">
        <table class="table se-table align-middle mb-0">
            <thead>
                <tr><th>No</th><th>Nama</th><th>Email</th><th>Telepon</th><th class="text-center">Pesanan</th><th>Terdaftar</th></tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $i => $customer): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td class="fw-semibold"><?= esc($customer['name']) ?></td>
                        <td><?= esc($customer['email']) ?></td>
                        <td><?= esc($customer['phone']) ?></td>
                        <td class="text-center"><?= esc($customer['order_count']) ?></td>
                        <td><?= esc(date('d M Y', strtotime($customer['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
