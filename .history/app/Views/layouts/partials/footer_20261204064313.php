<footer class="se-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="se-brand se-brand-light mb-3 d-inline-flex" href="<?= url_to('home') ?>">
                    <span class="se-brand-mark"><i class="bi bi-bag-check-fill"></i></span>
                    ShopEase
                </a>
                <p class="mb-0">Toko online untuk kebutuhan harian. Pilih produk, bayar lewat transfer, dan pantau pesanan sampai tiba di rumah.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Belanja</h6>
                <ul class="list-unstyled">
                    <li><a href="<?= url_to('catalog') ?>">Semua Produk</a></li>
                    <li><a href="<?= url_to('cart') ?>">Keranjang</a></li>
                    <li><a href="<?= url_to('orders') ?>">Pesanan Saya</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h6>ShopEase</h6>
                <ul class="list-unstyled">
                    <li><a href="<?= url_to('about') ?>">Tentang Kami</a></li>
                    <li><a href="<?= url_to('contact') ?>">Kontak</a></li>
                    <li><a href="<?= url_to('admin.dashboard') ?>">Panel Admin</a></li>
                </ul>
            </div>
        </div>
        <div class="se-footer-bottom">
            &copy; <?= date('Y') ?> ShopEase. Dibuat dengan CodeIgniter 4 dan Bootstrap 5.
        </div>
    </div>
</footer>
