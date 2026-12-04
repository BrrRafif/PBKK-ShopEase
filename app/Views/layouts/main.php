<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase') ?> | ShopEase</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- theme.css berisi semua warna; shopease.css berisi gaya komponen -->
    <link href="<?= base_url('css/theme.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/shopease.css') ?>" rel="stylesheet">
</head>
<body class="se-body">

<?= $this->include('layouts/partials/navbar') ?>

<main class="se-main">
    <?php if (session()->getFlashdata('success') || session()->getFlashdata('error')): ?>
        <div class="container pt-3">
            <?= $this->include('layouts/partials/flash') ?>
        </div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
</main>

<?= $this->include('layouts/partials/footer') ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
