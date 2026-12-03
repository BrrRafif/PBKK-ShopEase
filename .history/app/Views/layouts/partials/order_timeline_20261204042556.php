<?php
/**
 * Alur status pesanan. Variabel: $order
 */
$steps = [
    'pending_payment'      => ['Pesanan dibuat', 'receipt'],
    'waiting_verification' => ['Bukti diunggah', 'upload'],
    'processing'           => ['Diproses', 'box-seam'],
    'shipped'              => ['Dikirim', 'truck'],
    'completed'            => ['Selesai', 'check2-circle'],
];
$keys    = array_keys($steps);
$current = array_search($order['order_status'], $keys, true);
?>
<?php if ($order['order_status'] === 'cancelled'): ?>
    <div class="se-notice se-notice-danger"><i class="bi bi-x-circle"></i><span>Pesanan ini dibatalkan.</span></div>
<?php else: ?>
    <ol class="se-timeline">
        <?php foreach ($steps as $key => [$label, $icon]): ?>
            <?php $index = array_search($key, $keys, true); ?>
            <li class="<?= $index < $current ? 'is-done' : ($index === $current ? 'is-current' : '') ?>">
                <span class="se-timeline-dot"><i class="bi bi-<?= $icon ?>"></i></span>
                <span class="se-timeline-label"><?= esc($label) ?></span>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>
