<?php
/**
 * Isian form kategori, dipakai oleh create.php dan edit.php.
 * Variabel: $category (null saat tambah)
 */
?>
<div class="mb-3">
    <label for="name" class="form-label">Nama kategori</label>
    <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name', $category['name'] ?? '')) ?>" placeholder="Contoh: Elektronik" required minlength="3">
    <small class="text-muted">Minimal 3 karakter. Slug dibuat otomatis dengan <code>url_title()</code>, misalnya <code>rumah-tangga</code>.</small>
</div>
<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" class="form-control" rows="3"><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
</div>
<div class="form-check form-switch mb-4">
    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= ($category['is_active'] ?? 1) ? 'checked' : '' ?>>
    <label class="form-check-label" for="is_active">Tampilkan di toko</label>
</div>
