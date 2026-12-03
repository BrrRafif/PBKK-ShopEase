<?php
/**
 * Tabel item pesanan dengan harga snapshot. Variabel: $order
 */
?>
<div class="table-responsive">
    <table class="table se-table align-middle mb-0">
        <thead>
            <tr>
                <th>Produk</th>
                <th class="text-end">Harga saat beli</th>
                <th class="text-center">Jumlah</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td><?= esc($item['product_name']) ?></td>
                    <td class="text-end"><?= rupiah($item['price']) ?></td>
                    <td class="text-center"><?= esc($item['quantity']) ?></td>
                    <td class="text-end"><?= rupiah($item['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end"><?= rupiah($order['subtotal']) ?></td></tr>
            <tr><td colspan="3" class="text-end">Ongkos kirim</td><td class="text-end"><?= rupiah($order['shipping_cost']) ?></td></tr>
            <tr class="se-tfoot-total"><td colspan="3" class="text-end">Total</td><td class="text-end"><?= rupiah($order['total']) ?></td></tr>
        </tfoot>
    </table>
</div>
