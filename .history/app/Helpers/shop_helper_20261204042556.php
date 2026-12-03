<?php

/**
 * Helper ShopEase: format rupiah, label status, dan jumlah keranjang.
 * Didaftarkan di BaseController melalui $helpers = ['url', 'shop'].
 */

use App\Models\CartItemModel;
use App\Models\UserModel;

if (! function_exists('rupiah')) {
    function rupiah(int|float $amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }
}

if (! function_exists('order_status_list')) {
    /**
     * Status pesanan sesuai PRD bagian 9.1: [label, warna badge].
     */
    function order_status_list(): array
    {
        return [
            'pending_payment'      => ['Menunggu Pembayaran', 'warning'],
            'waiting_verification' => ['Menunggu Verifikasi', 'info'],
            'processing'           => ['Diproses', 'success'],
            'shipped'              => ['Dikirim', 'info'],
            'completed'            => ['Selesai', 'success'],
            'cancelled'            => ['Dibatalkan', 'danger'],
        ];
    }
}

if (! function_exists('payment_status_list')) {
    /**
     * Status pembayaran sesuai PRD bagian 9.2.
     */
    function payment_status_list(): array
    {
        return [
            'unpaid'    => ['Belum Dibayar', 'neutral'],
            'submitted' => ['Bukti Diunggah', 'info'],
            'verified'  => ['Terverifikasi', 'success'],
            'rejected'  => ['Ditolak', 'danger'],
        ];
    }
}

if (! function_exists('shipment_status_list')) {
    function shipment_status_list(): array
    {
        return [
            'in_transit' => ['Dalam Perjalanan', 'info'],
            'delivered'  => ['Diterima', 'success'],
        ];
    }
}

if (! function_exists('status_badge')) {
    /**
     * Badge status. $type: order, payment, atau shipment.
     */
    function status_badge(string $type, string $status): string
    {
        $list = match ($type) {
            'payment'  => payment_status_list(),
            'shipment' => shipment_status_list(),
            default    => order_status_list(),
        };

        [$label, $tone] = $list[$status] ?? [$status, 'neutral'];

        return '<span class="se-badge se-badge-' . esc($tone, 'attr') . '">' . esc($label) . '</span>';
    }
}

if (! function_exists('cart_count')) {
    /**
     * Jumlah barang di keranjang untuk ikon navbar.
     */
    function cart_count(): int
    {
        return (new CartItemModel())->countFor(UserModel::DEMO_CUSTOMER_ID);
    }
}
