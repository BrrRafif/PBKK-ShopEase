<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $area = $area ?? 'admin'; ?>
    <title><?= esc($title ?? 'Admin') ?> | <?= $area === 'operator' ? 'Operator' : 'Admin' ?> ShopEase</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- theme.css berisi semua warna; shopease.css berisi gaya komponen -->
    <link href="<?= base_url('css/theme.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/shopease.css') ?>" rel="stylesheet">
</head>
<body class="se-admin-body">

<!-- Sidebar desktop -->
<aside class="se-sidebar d-none d-lg-flex">
    <?= $this->include('layouts/partials/admin_menu') ?>
</aside>

<!-- Sidebar ponsel -->
<div class="offcanvas offcanvas-start se-sidebar" tabindex="-1" id="adminMenu" aria-label="Menu admin">
    <?= $this->include('layouts/partials/admin_menu') ?>
</div>

<div class="se-admin-main">
    <header class="se-admin-top">
        <button class="btn se-btn-ghost d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMenu" aria-label="Buka menu">
            <i class="bi bi-list fs-4"></i>
        </button>
        <h1 class="se-admin-title"><?= esc($title ?? 'Admin') ?></h1>
        <div class="ms-auto d-flex align-items-center gap-2">
            <a href="<?= url_to('home') ?>" class="btn se-btn-outline btn-sm"><i class="bi bi-shop"></i> <span class="d-none d-sm-inline">Lihat Toko</span></a>
            <span class="se-user-chip"><i class="bi bi-person-circle"></i> <span class="d-none d-sm-inline"><?= esc(session('name')) ?></span></span>
            <form action="<?= url_to('logout') ?>" method="post" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn se-btn-outline btn-sm"><i class="bi bi-box-arrow-right"></i> <span class="d-none d-sm-inline">Logout</span></button>
            </form>
        </div>
    </header>

    <div class="se-admin-content">
        <?= $this->include('layouts/partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
