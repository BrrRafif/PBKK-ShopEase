<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="se-page-head se-page-head-sm">
    <div class="container">
        <h1>Keranjang Belanja</h1>
        <p>Periksa produk dan jumlahnya sebelum checkout.</p>
    </div>
</section>

<section class="se-section pt-3">
    <div class="container">
        <?= view('layouts/partials/demo_notice', ['notice' => 'Isi keranjang masih contoh. Tambah, ubah, dan hapus item aktif setelah login dan database dibuat.']) ?>

        <?php if ($items === []): ?>
            <div class="se-empty">
                <i class="bi bi-bag"></i>
                <h2>Keranjang masih kosong</h2>
                <p>Yuk, pilih produk dari katalog.</p>
                <a href="<?= url_to('catalog') ?>" class="btn se-btn-primary">Ke Katalog</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="se-card p-0">
                        <div class="table-responsive">
                            <table class="table se-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <?php $p = $item['product']; ?>
                                        <tr>
                                            <td>
                                                <div class="se-line-item">
                                                    <span class="se-mini-thumb se-tile"><i class="bi bi-<?= esc($p['icon'], 'attr') ?>"></i></span>
                                                    <div>
                                                        <a href="<?= url_to('product.detail', $p['slug']) ?>" class="fw-semibold"><?= esc($p['name']) ?></a>
                                                        <small class="d-block text-muted">Stok: <?= esc($p['stock']) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end"><?= rupiah($p['price']) ?></td>
                                            <td class="text-center">
                                                <input type="number" class="form-control form-control-sm se-qty mx-auto" value="<?= esc($item['quantity']) ?>" min="1" max="<?= esc($p['stock']) ?>" aria-label="Jumlah <?= esc($p['name'], 'attr') ?>">
                                            </td>
                                            <td class="text-end fw-semibold"><?= rupiah($item['subtotal']) ?></td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm se-btn-ghost" aria-label="Hapus <?= esc($p['name'], 'attr') ?>"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <a href="<?= url_to('catalog') ?>" class="se-link-back mt-3 d-inline-block"><i class="bi bi-arrow-left"></i> Lanjut belanja</a>
                </div>

                <div class="col-lg-4">
                    <div class="se-card se-summary">
                        <h2>Ringkasan</h2>
                        <div class="se-summary-row"><span>Jumlah barang</span><span><?= esc(array_sum(array_column($items, 'quantity'))) ?></span></div>
                        <div class="se-summary-row se-summary-total"><span>Total</span><span><?= rupiah($total) ?></span></div>
                        <small class="text-muted d-block mb-3">Ongkos kirim dihitung di halaman checkout.</small>
                        <a href="<?= url_to('checkout') ?>" class="btn se-btn-cta w-100">Checkout</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
