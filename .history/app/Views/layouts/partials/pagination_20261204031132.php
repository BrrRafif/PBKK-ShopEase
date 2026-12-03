<?php
/**
 * Pagination sederhana untuk data array.
 * Variabel: $page, $totalPages, $baseUrl, $query (parameter GET lain).
 */
if ($totalPages <= 1) {
    return;
}

$link = static fn (int $p) => $baseUrl . '?' . http_build_query(array_filter($query + ['page' => $p], static fn ($v) => $v !== '' && $v !== null));
?>
<nav aria-label="Halaman katalog" class="mt-4">
    <ul class="pagination se-pagination justify-content-center">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $link(max(1, $page - 1)) ?>" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= $link($i) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $link(min($totalPages, $page + 1)) ?>" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></a>
        </li>
    </ul>
</nav>
