<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-auth">
    <div class="container">
        <div class="se-auth-card">
            <div class="se-auth-side">
                <span class="se-brand-mark"><i class="bi bi-bag-check-fill"></i></span>
                <h1>Selamat datang kembali</h1>
                <p>Masuk untuk melihat keranjang, melanjutkan checkout, dan memantau pesananmu.</p>
            </div>
            <div class="se-auth-form">
                <h2>Masuk</h2>

                <?php if (isset($validation)): ?>
                    <div class="se-notice se-notice-danger mb-3" role="alert">
                        <i class="bi bi-exclamation-circle"></i>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($validation->getErrors() as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('login') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= set_value('email') ?>" placeholder="nama@email.com" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn se-btn-primary w-100">Masuk</button>
                </form>

                <p class="se-auth-switch">Belum punya akun? <a href="<?= url_to('register') ?>">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
