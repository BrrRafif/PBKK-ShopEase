<?php

use App\Models\CartItemModel;

if (! function_exists('rupiah')) {
    function rupiah(int|float $amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }
}

if (! function_exists('order_status_list')) {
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
    function cart_count(): int
    {
        if (session('role') != 'customer') return 0;

        return (new CartItemModel())->countFor(UserModel::DEMO_CUSTOMER_ID);
    }

if (! function_exists('product_image_url')) {
    function product_image_url(?string $image): ?string
    {
        if ($image === null || $image === '') {
            return null;
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        return base_url('uploads/products/' . $image);
    }
}
}
