<?php

namespace App\Models;

/**
 * Data sementara tabel `orders` (header pesanan).
 * Kolom mengikuti PRD: id_user, id_address, order_number, order_date,
 * subtotal, shipping_cost, total, order_status, notes.
 * Rincian item, pembayaran, dan pengiriman diambil dari Model masing-masing,
 * seperti JOIN ke tabel order_items, payments, dan shipments.
 */
class OrderModel
{
    /** Ongkir tetap (PRD bagian 20: ongkir berupa nilai tetap). */
    public const SHIPPING_COST = 15000;

    protected array $orders = [
        ['id_order' => 1, 'id_user' => 3, 'id_address' => 1, 'order_number' => 'SE-20261121-0001', 'order_date' => '2026-11-21 10:15:00', 'shipping_cost' => 15000, 'order_status' => 'completed', 'notes' => null],
        ['id_order' => 2, 'id_user' => 4, 'id_address' => 3, 'order_number' => 'SE-20261126-0002', 'order_date' => '2026-11-26 19:40:00', 'shipping_cost' => 15000, 'order_status' => 'shipped', 'notes' => 'Tolong dibungkus bubble wrap.'],
        ['id_order' => 3, 'id_user' => 3, 'id_address' => 2, 'order_number' => 'SE-20261129-0003', 'order_date' => '2026-11-29 08:05:00', 'shipping_cost' => 15000, 'order_status' => 'processing', 'notes' => null],
        ['id_order' => 4, 'id_user' => 5, 'id_address' => 4, 'order_number' => 'SE-20261202-0004', 'order_date' => '2026-12-02 21:22:00', 'shipping_cost' => 15000, 'order_status' => 'waiting_verification', 'notes' => null],
        ['id_order' => 5, 'id_user' => 3, 'id_address' => 1, 'order_number' => 'SE-20261203-0005', 'order_date' => '2026-12-03 16:48:00', 'shipping_cost' => 15000, 'order_status' => 'pending_payment', 'notes' => null],
        ['id_order' => 6, 'id_user' => 4, 'id_address' => 3, 'order_number' => 'SE-20261128-0006', 'order_date' => '2026-11-28 13:30:00', 'shipping_cost' => 15000, 'order_status' => 'cancelled', 'notes' => null],
    ];

    public function findAll(?string $status = null): array
    {
        $orders = array_map(fn ($o) => $this->withDetails($o), $this->orders);

        if ($status !== null && $status !== '') {
            $orders = array_filter($orders, static fn ($o) => $o['order_status'] === $status);
        }

        usort($orders, static fn ($a, $b) => strcmp($b['order_date'], $a['order_date']));

        return $orders;
    }

    public function findByNumber(string $orderNumber): ?array
    {
        foreach ($this->orders as $order) {
            if ($order['order_number'] === $orderNumber) {
                return $this->withDetails($order);
            }
        }

        return null;
    }

    public function forUser(int $idUser): array
    {
        return array_values(array_filter($this->findAll(), static fn ($o) => $o['id_user'] === $idUser));
    }

    /**
     * Pesanan dengan bukti pembayaran yang menunggu pemeriksaan.
     */
    public function waitingVerification(): array
    {
        return array_values(array_filter($this->findAll(), static fn ($o) => $o['payment_status'] === 'submitted'));
    }

    /**
     * Antrean operator: pesanan yang sudah dibayar dan perlu dikirim/dipantau.
     */
    public function fulfillmentQueue(): array
    {
        return array_values(array_filter($this->findAll(), static fn ($o) => in_array($o['order_status'], ['processing', 'shipped'], true)));
    }

    public function countByStatus(): array
    {
        $counts = array_fill_keys(array_keys(order_status_list()), 0);

        foreach ($this->orders as $order) {
            $counts[$order['order_status']]++;
        }

        return $counts;
    }

    /**
     * Pesanan yang dihitung sebagai penjualan (HOL Praktikum 11):
     * order_status IN ('processing', 'shipped', 'completed').
     */
    public function sales(?string $from = null, ?string $to = null): array
    {
        return array_values(array_filter($this->findAll(), static function ($o) use ($from, $to) {
            $date = substr($o['order_date'], 0, 10);

            return in_array($o['order_status'], ['processing', 'shipped', 'completed'], true)
                && ($from === null || $from === '' || $date >= $from)
                && ($to === null || $to === '' || $date <= $to);
        }));
    }

    /**
     * Menggabungkan header pesanan dengan item, alamat, customer,
     * pembayaran, dan pengiriman. Subtotal dan total dihitung ulang
     * di server dari harga snapshot (BR-005).
     */
    protected function withDetails(array $order): array
    {
        $items    = (new OrderItemModel())->forOrder($order['id_order']);
        $payment  = (new PaymentModel())->findByOrder($order['id_order']);
        $customer = (new UserModel())->find($order['id_user']);

        $order['items']          = $items;
        $order['item_count']     = array_sum(array_column($items, 'quantity'));
        $order['subtotal']       = array_sum(array_column($items, 'subtotal'));
        $order['total']          = $order['subtotal'] + $order['shipping_cost'];
        $order['customer_name']  = $customer['name'] ?? '-';
        $order['address']        = AddressModel::format((new AddressModel())->find($order['id_address']));
        $order['payment']        = $payment;
        $order['payment_status'] = $payment['payment_status'] ?? 'unpaid';
        $order['payment_method'] = $payment['method'] ?? '-';
        $order['shipment']       = (new ShipmentModel())->findByOrder($order['id_order']);

        return $order;
    }
}
