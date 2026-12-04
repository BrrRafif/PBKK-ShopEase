<?php
/**
 * Isian form produk, dipakai oleh create.php dan edit.php.
 * Variabel: $product (null saat tambah), $categories
 */
?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="name" class="form-label">Nama produk</label>
            <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name', $product['name'] ?? '')) ?>" required>
        </div>
        <div class="mb-3">
            <label for="id_category" class="form-label">Kategori</label>
            <select id="id_category" name="id_category" class="form-select" required>
                <option value="">Pilih kategori</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= esc($c['id_category'], 'attr') ?>" <?= ($product['id_category'] ?? null) === $c['id_category'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label for="price" class="form-label">Harga (Rp)</label>
                <input type="number" id="price" name="price" class="form-control" min="0" value="<?= esc(old('price', $product['price'] ?? '')) ?>" required>
            </div>
            <div class="col-sm-6">
                <label for="stock" class="form-label">Stok</label>
                <input type="number" id="stock" name="stock" class="form-control" min="0" step="1" value="<?= esc(old('stock', $product['stock'] ?? '')) ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea id="description" name="description" class="form-control" rows="4"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
        </div>
        <div class="mb-0">
            <span class="form-label d-block">Status</span>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status" id="status_active" value="active" <?= ($product['status'] ?? 'active') === 'active' ? 'checked' : '' ?>>
                <label class="form-check-label" for="status_active">Aktif</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status" id="status_inactive" value="inactive" <?= ($product['status'] ?? '') === 'inactive' ? 'checked' : '' ?>>
                <label class="form-check-label" for="status_inactive">Nonaktif</label>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <label for="image" class="form-label">Foto produk</label>
        <div class="se-upload-preview se-tile">
            <i class="bi bi-<?= esc($product['icon'] ?? 'image', 'attr') ?>"></i>
        </div>
        <input type="file" id="image" name="image" class="form-control mt-2" accept="image/jpeg,image/png,image/webp">
        <small class="text-muted">JPG, PNG, atau WEBP, maksimal 2 MB. Disimpan di <code>public/uploads/products</code> dengan nama acak.</small>
    </div>
</div>
