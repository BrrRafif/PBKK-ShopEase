<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<a href="<?= url_to('admin.products') ?>" class="se-link-back"><i class="bi bi-arrow-left"></i> Kembali ke daftar produk</a>

<div class="se-card p-4 mt-3">
    <?= view('layouts/partials/demo_notice', []) ?>

    <form action="<?= site_url('admin/products/update/' . $product['id_product']) ?>" method="post" enctype="multipart/form-data" onsubmit="return false;">
        <?= csrf_field() ?>
        <?= $this->include('admin/products/form_fields') ?>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn se-btn-primary">Simpan Perubahan</button>
            <a href="<?= url_to('admin.products') ?>" class="btn se-btn-outline">Batal</a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
