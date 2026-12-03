<?php
/**
 * Pemberitahuan bahwa formulir belum menyimpan data.
 * Variabel opsional: $notice
 */
?>
<div class="se-notice" role="note">
    <i class="bi bi-info-circle"></i>
    <span><?= esc($notice ?? 'Halaman ini masih memakai data contoh. Penyimpanan data diaktifkan setelah modul database dibuat.') ?></span>
</div>
