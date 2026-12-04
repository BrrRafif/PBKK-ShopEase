<?php
/**
 * Pesan flash (sukses/error) dari session, tampil sekali lalu hilang.
 */
?>
<?php if (session()->getFlashdata('success')): ?>
    <div class="se-notice se-notice-success" role="status">
        <i class="bi bi-check-circle"></i>
        <span><?= esc(session()->getFlashdata('success')) ?></span>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="se-notice se-notice-danger mb-3" role="alert">
        <i class="bi bi-exclamation-circle"></i>
        <span><?= esc(session()->getFlashdata('error')) ?></span>
    </div>
<?php endif; ?>
