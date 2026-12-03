<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-head">
    <div class="container">
        <span class="se-eyebrow">Tentang Kami</span>
        <h1>Satu katalog untuk semua kebutuhan harian</h1>
        <p>ShopEase membantu toko mengelola katalog, stok, pesanan, pembayaran, dan pengiriman dalam satu aplikasi web.</p>
    </div>
</section>

<section class="se-section pb-0">
    <div class="container">
        <div class="row g-3">
            <?php foreach ($stats as $label => $value): ?>
                <div class="col-6 col-lg-3">
                    <div class="se-stat">
                        <div><small><?= esc($label) ?></small><strong><?= esc($value) ?></strong></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="se-section">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <div class="se-card p-4">
                    <h2 class="h5 mb-3">Latar belakang</h2>
                    <p>Penjualan yang dicatat manual atau lewat pesan sering membuat informasi stok tidak sama, pesanan sulit direkap, dan status transaksi lambat diperbarui. ShopEase dibuat untuk menyatukan proses itu dalam satu katalog terpusat.</p>
                    <p class="mb-0">Customer cukup memilih produk, checkout, mengunggah bukti transfer, lalu memantau pesanan. Di sisi toko, admin memverifikasi pembayaran dan operator menyiapkan pengiriman.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="se-card p-4">
                    <h2 class="h5 mb-3">Yang kami utamakan</h2>
                    <ul class="se-check-list mb-0">
                        <li><strong>Katalog jelas.</strong> Harga, stok, dan deskripsi produk selalu terbaru.</li>
                        <li><strong>Transaksi tercatat.</strong> Harga saat membeli disimpan, jadi riwayat pesanan tidak berubah.</li>
                        <li><strong>Pembayaran aman.</strong> Bukti transfer diperiksa admin sebelum pesanan diproses.</li>
                        <li><strong>Pesanan terlacak.</strong> Status dan nomor resi bisa dilihat kapan saja.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-md-4">
                <div class="se-card se-role-card">
                    <i class="bi bi-person"></i>
                    <h3>Customer</h3>
                    <p>Mencari produk, mengelola keranjang, checkout, membayar, dan memantau pesanan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="se-card se-role-card">
                    <i class="bi bi-person-gear"></i>
                    <h3>Administrator</h3>
                    <p>Mengelola katalog, stok, pesanan, verifikasi pembayaran, dan laporan penjualan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="se-card se-role-card">
                    <i class="bi bi-box-seam"></i>
                    <h3>Operator</h3>
                    <p>Menyiapkan pesanan dan memperbarui status pemrosesan serta pengiriman.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
