<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
// Pesan error per kolom (jika validasi gagal)
$errors  = isset($validation) ? $validation->getErrors() : [];
$invalid = static fn (string $field) => isset($errors[$field]) ? 'is-invalid' : '';
?>

<section class="se-auth">
    <div class="container">
        <div class="se-auth-card">
            <div class="se-auth-side">
                <span class="se-brand-mark"><i class="bi bi-bag-check-fill"></i></span>
                <h1>Buat akun ShopEase</h1>
                <p>Dengan akun, keranjangmu tersimpan dan semua pesanan bisa dipantau di satu tempat.</p>
            </div>
            <div class="se-auth-form">
                <h2>Daftar</h2>

                <form action="<?= site_url('register') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama lengkap</label>
                        <input type="text" id="name" name="name" class="form-control <?= $invalid('name') ?>" value="<?= set_value('name') ?>" placeholder="Nama lengkap" required>
                        <div class="invalid-feedback"><?= esc($errors['name'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control <?= $invalid('email') ?>" value="<?= set_value('email') ?>" placeholder="nama@email.com" required>
                        <div class="invalid-feedback"><?= esc($errors['email'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor telepon</label>
                        <input type="text" id="phone" name="phone" class="form-control <?= $invalid('phone') ?>" value="<?= set_value('phone') ?>" placeholder="08xxxxxxxxxx">
                        <div class="invalid-feedback"><?= esc($errors['phone'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea id="address" name="address" class="form-control" rows="2"><?= set_value('address') ?></textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control <?= $invalid('password') ?>" placeholder="Minimal 8 karakter" required>
                            <div class="invalid-feedback"><?= esc($errors['password'] ?? '') ?></div>
                        </div>
                        <div class="col-sm-6">
                            <label for="password_confirm" class="form-label">Konfirmasi password</label>
                            <input type="password" id="password_confirm" name="password_confirm" class="form-control <?= $invalid('password_confirm') ?>" placeholder="Ulangi password" required>
                            <div class="invalid-feedback"><?= esc($errors['password_confirm'] ?? '') ?></div>
                        </div>
                    </div>
                    <button type="submit" class="btn se-btn-primary w-100">Daftar Sekarang</button>
                </form>

                <p class="se-auth-switch">Sudah punya akun? <a href="<?= url_to('login') ?>">Masuk</a></p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
