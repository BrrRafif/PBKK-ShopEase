<nav class="navbar navbar-expand-lg se-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand se-brand" href="<?= url_to('home') ?>">
            <span class="se-brand-mark"><i class="bi bi-bag-check-fill"></i></span>
            ShopEase
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= url_is('/') ? 'active' : '' ?>" href="<?= url_to('home') ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('catalog*') || url_is('product*') ? 'active' : '' ?>" href="<?= url_to('catalog') ?>">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('about') ? 'active' : '' ?>" href="<?= url_to('about') ?>">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= url_is('contact') ? 'active' : '' ?>" href="<?= url_to('contact') ?>">Kontak</a>
                </li>
            </ul>

            <form class="se-search me-lg-3 mb-2 mb-lg-0" action="<?= url_to('catalog') ?>" method="get" role="search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" class="form-control" placeholder="Cari produk..."
                       value="<?= esc(service('request')->getGet('q') ?? '') ?>" aria-label="Cari produk">
            </form>

            <div class="d-flex align-items-center gap-2">
                <?php if (session('role') === 'customer'): ?>
                    <a class="se-icon-btn position-relative <?= url_is('cart') ? 'active' : '' ?>" href="<?= url_to('cart') ?>" aria-label="Keranjang">
                        <i class="bi bi-bag"></i>
                        <?php if (cart_count() > 0): ?>
                            <span class="se-cart-count"><?= cart_count() ?></span>
                        <?php endif; ?>
                    </a>
                    <a class="se-icon-btn <?= url_is('orders*') ? 'active' : '' ?>" href="<?= url_to('orders') ?>" aria-label="Pesanan saya">
                        <i class="bi bi-receipt"></i>
                    </a>
                <?php endif; ?>

                <?php if (session('isLoggedIn')): ?>
                    <div class="dropdown">
                        <button class="btn se-btn-outline btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?= esc(session('name')) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted"><?= esc(session('email')) ?> · <?= esc(ucfirst(session('role'))) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php if (session('role') === 'admin'): ?>
                                <li><a class="dropdown-item" href="<?= url_to('admin.dashboard') ?>"><i class="bi bi-grid-1x2"></i> Dashboard Admin</a></li>
                            <?php elseif (session('role') === 'operator'): ?>
                                <li><a class="dropdown-item" href="<?= url_to('operator.dashboard') ?>"><i class="bi bi-box-seam"></i> Dashboard Operator</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="<?= url_to('orders') ?>"><i class="bi bi-receipt"></i> Pesanan Saya</a></li>
                            <?php endif; ?>
                            <li>
                                <form action="<?= url_to('logout') ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn se-btn-outline btn-sm" href="<?= url_to('login') ?>">Masuk</a>
                    <a class="btn se-btn-primary btn-sm" href="<?= url_to('register') ?>">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
