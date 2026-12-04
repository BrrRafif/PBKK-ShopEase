<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="se-admin-actions">
    <form class="se-toolbar mb-0" method="get" action="<?= url_to('admin.products') ?>">
        <div class="se-toolbar-search">
            <i class="bi bi-search"></i>
            <input type="search" name="q" class="form-control" value="<?= esc($keyword) ?>" placeholder="Cari produk" aria-label="Cari produk">
        </div>
        <select name="category" class="form-select" aria-label="Filter kategori" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= esc($c['id_category'], 'attr') ?>" <?= $idCategory === $c['id_category'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <a href="<?= url_to('admin.products.create') ?>" class="btn se-btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>

<div class="se-card p-0">
    <div class="table-responsive">
        <table class="table se-table align-middle mb-0">
            <thead>
                <tr><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-center">Stok</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                <?php if ($products === []): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Produk tidak ditemukan.</td></tr>
                <?php endif; ?>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <div class="se-line-item">
                                <span class="se-mini-thumb se-tile"><i class="bi bi-<?= esc($product['icon'], 'attr') ?>"></i></span>
                                <strong><?= esc($product['name']) ?></strong>
                            </div>
                        </td>
                        <td><?= esc($product['category_name']) ?></td>
                        <td class="text-end"><?= rupiah($product['price']) ?></td>
                        <td class="text-center">
                            <span class="<?= $product['stock'] < 1 ? 'text-danger fw-bold' : ($product['stock'] <= 10 ? 'text-warning-emphasis fw-bold' : '') ?>"><?= esc($product['stock']) ?></span>
                        </td>
                        <td><?= $product['status'] === 'active' ? '<span class="se-badge se-badge-success">Aktif</span>' : '<span class="se-badge se-badge-neutral">Nonaktif</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url_to('admin.products.edit', $product['id_product']) ?>" class="btn btn-sm se-btn-outline"><i class="bi bi-pencil"></i> Ubah</a>
                            <button type="button" class="btn btn-sm se-btn-ghost" aria-label="Nonaktifkan"><i class="bi bi-eye-slash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
