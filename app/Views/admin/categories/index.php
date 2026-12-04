<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="se-admin-actions">
    <p class="mb-0 text-muted"><?= count($categories) ?> kategori</p>
    <a href="<?= url_to('admin.categories.create') ?>" class="btn se-btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
</div>

<div class="se-card p-0">
    <div class="table-responsive">
        <table class="table se-table align-middle mb-0">
            <thead>
                <tr><th>No</th><th>Nama</th><th>Slug</th><th class="text-center">Produk</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $i => $category): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <div class="se-line-item">
                                <span class="se-mini-thumb se-tile"><i class="bi bi-<?= esc($category['icon'], 'attr') ?>"></i></span>
                                <div>
                                    <strong><?= esc($category['name']) ?></strong>
                                    <small class="d-block text-muted"><?= esc($category['description']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td><code><?= esc($category['slug']) ?></code></td>
                        <td class="text-center"><?= esc($counts[$category['id_category']] ?? 0) ?></td>
                        <td><?= $category['is_active'] ? '<span class="se-badge se-badge-success">Aktif</span>' : '<span class="se-badge se-badge-neutral">Nonaktif</span>' ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= url_to('admin.categories.edit', $category['id_category']) ?>" class="btn btn-sm se-btn-outline"><i class="bi bi-pencil"></i> Ubah</a>
                            <button type="button" class="btn btn-sm se-btn-ghost" disabled title="Kategori yang masih punya produk tidak bisa dihapus"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
