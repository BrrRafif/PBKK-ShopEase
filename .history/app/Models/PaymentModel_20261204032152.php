<?php

namespace App\Models;

/**
 * Data sementara tabel `payments` (HOL Praktikum 10).
 * Status pembayaran disimpan terpisah dari status pesanan (BR-008).
 */
class PaymentModel
{
    protected array $payments = [
        ['id_payment' => 1, 'id_order' => 1, 'method' => 'Transfer BCA', 'amount' => 472000, 'proof_file' => '1732160000_a1b2c3.jpg', 'payment_status' => 'verified', 'verified_by' => 1, 'verified_at' => '2026-11-21 13:02:00'],
        ['id_payment' => 2, 'id_order' => 2, 'method' => 'Transfer Mandiri', 'amount' => 693000, 'proof_file' => '1732620000_d4e5f6.jpg', 'payment_status' => 'verified', 'verified_by' => 1, 'verified_at' => '2026-11-26 21:10:00'],
        ['id_payment' => 3, 'id_order' => 3, 'method' => 'Transfer BCA', 'amount' => 465000, 'proof_file' => '1732840000_g7h8i9.jpg', 'payment_status' => 'verified', 'verified_by' => 1, 'verified_at' => '2026-11-29 10:30:00'],
        ['id_payment' => 4, 'id_order' => 4, 'method' => 'Transfer BRI', 'amount' => 562000, 'proof_file' => '1733150000_j1k2l3.jpg', 'payment_status' => 'submitted', 'verified_by' => null, 'verified_at' => null],
        ['id_payment' => 5, 'id_order' => 5, 'method' => 'Transfer BCA', 'amount' => 299000, 'proof_file' => null, 'payment_status' => 'unpaid', 'verified_by' => null, 'verified_at' => null],
        ['id_payment' => 6, 'id_order' => 6, 'method' => 'Transfer Mandiri', 'amount' => 204000, 'proof_file' => null, 'payment_status' => 'unpaid', 'verified_by' => null, 'verified_at' => null],
    ];

    public function findByOrder(int $idOrder): ?array
    {
        foreach ($this->payments as $payment) {
            if ($payment['id_order'] === $idOrder) {
                return $payment;
            }
        }

        return null;
    }
}
