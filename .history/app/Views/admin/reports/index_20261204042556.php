<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<form class="se-card p-3 mb-3 d-flex flex-wrap gap-2 align-items-end" method="get" action="<?= url_to('admin.reports') ?>">
    <div>
        <label for="from" class="form-label small mb-1">Dari tanggal</label>
        <input type="date" id="from" name="from" class="form-control" value="<?= esc($from, 'attr') ?>">
    </div>
    <div>
        <label for="to" class="form-label small mb-1">Sampai tanggal</label>
        <input type="date" id="to" name="to" class="form-control" value="<?= esc($to, 'attr') ?>">
    </div>
    <button type="submit" class="btn se-btn-primary">Tampilkan</button>
    <a href="<?= url_to('admin.reports') ?>" class="btn se-btn-outline">Reset</a>
</form>

<div class="row g-3 mb-3">
    <div class="col-sm-6">
        <div class="se-stat">
            <span class="se-stat-icon"><i class="bi bi-receipt"></i></span>
            <div><small>Pesanan terjual</small><strong><?= count($sales) ?></strong></div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="se-stat">
            <span class="se-stat-icon"><i class="bi bi-cash-stack"></i></span>
            <div><small>Total penjualan</small><strong><?= rupiah($total) ?></strong></div>
        </div>
    </div>
</div>

<div class="se-card p-0">
    <div class="se-card-head">
        <h2>Rekap Harian</h2>
        <small class="text-muted">Status: diproses, dikirim, selesai</small>
    </div>
    <div class="table-responsive">
        <table class="table se-table align-middle mb-0">
            <thead><tr><th>Tanggal</th><th class="text-center">Jumlah Pesanan</th><th class="text-end">Penjualan</th></tr></thead>
            <tbody>
                <?php if ($daily === []): ?>
                    <tr><td colspan="3" class="text-center text-muted py-4">Tidak ada penjualan pada periode ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($daily as $date => $row): ?>
                    <tr>
                        <td><?= esc(date('d M Y', strtotime($date))) ?></td>
                        <td class="text-center"><?= esc($row['orders']) ?></td>
                        <td class="text-end"><?= rupiah($row['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
