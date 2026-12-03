<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-head se-page-head-sm">
    <div class="container">
        <h1>Checkout</h1>
        <p>Pilih alamat pengiriman dan periksa pesananmu.</p>
    </div>
</section>

<section class="se-section pt-3">
    <div class="container">
        <?= view('layouts/partials/demo_notice', ['notice' => 'Tombol Buat Pesanan aktif setelah modul transaksi dibuat. Total di bawah dihitung ulang oleh server dari harga katalog.']) ?>

        <form action="<?= site_url('checkout') ?>" method="post" onsubmit="return false;">
            <?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="se-card p-4 mb-3">
                        <h2 class="h5 mb-3">Alamat Pengiriman</h2>
                        <?php foreach ($addresses as $address): ?>
                            <label class="se-address">
                                <input type="radio" name="id_address" value="<?= esc($address['id_address'], 'attr') ?>" <?= $address['is_default'] ? 'checked' : '' ?>>
                                <span>
                                    <strong><?= esc($address['recipient_name']) ?></strong> · <?= esc($address['phone']) ?>
                                    <?php if ($address['is_default']): ?><span class="se-badge se-badge-success ms-1">Utama</span><?php endif; ?>
                                    <span class="d-block text-muted"><?= esc($address['address']) ?>, <?= esc($address['city']) ?>, <?= esc($address['province']) ?> <?= esc($address['postal_code']) ?></span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="se-card p-4">
                        <h2 class="h5 mb-3">Catatan untuk Penjual</h2>
                        <textarea class="form-control" name="notes" rows="2" placeholder="Opsional, misalnya warna atau waktu pengiriman"></textarea>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="se-card se-summary">
                        <h2>Ringkasan Pesanan</h2>
                        <?php foreach ($items as $item): ?>
                            <div class="se-summary-item">
                                <span><?= esc($item['product']['name']) ?> <small class="text-muted">x<?= esc($item['quantity']) ?></small></span>
                                <span><?= rupiah($item['subtotal']) ?></span>
                            </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="se-summary-row"><span>Subtotal</span><span><?= rupiah($subtotal) ?></span></div>
                        <div class="se-summary-row"><span>Ongkos kirim</span><span><?= rupiah($shipping) ?></span></div>
                        <div class="se-summary-row se-summary-total"><span>Total</span><span><?= rupiah($total) ?></span></div>
                        <p class="small text-muted">Setelah pesanan dibuat, kamu akan mendapat instruksi transfer dan bisa mengunggah bukti pembayaran.</p>
                        <button type="submit" class="btn se-btn-cta w-100">Buat Pesanan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?= $this->endSection() ?>
