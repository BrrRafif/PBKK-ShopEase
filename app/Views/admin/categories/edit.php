<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<a href="<?= url_to('admin.categories') ?>" class="se-link-back"><i class="bi bi-arrow-left"></i> Kembali ke daftar kategori</a>

<div class="se-card p-4 mt-3 se-form-card">
    <?= view('layouts/partials/demo_notice', []) ?>

    <form action="<?= site_url('admin/categories/update/' . $category['id_category']) ?>" method="post" onsubmit="return false;">
        <?= csrf_field() ?>
        <?= $this->include('admin/categories/form_fields') ?>
        <div class="d-flex gap-2">
            <button type="submit" class="btn se-btn-primary">Simpan Perubahan</button>
            <a href="<?= url_to('admin.categories') ?>" class="btn se-btn-outline">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
