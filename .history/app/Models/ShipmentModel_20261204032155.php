<?php

namespace App\Models;

/**
 * Data sementara tabel `shipments` (HOL Praktikum 10).
 */
class ShipmentModel
{
    protected array $shipments = [
        ['id_shipment' => 1, 'id_order' => 1, 'courier' => 'JNE REG', 'tracking_number' => 'JNE0112233445', 'shipment_status' => 'delivered', 'shipped_at' => '2026-11-22 14:00:00', 'delivered_at' => '2026-11-24 11:30:00'],
        ['id_shipment' => 2, 'id_order' => 2, 'courier' => 'SiCepat BEST', 'tracking_number' => 'SCP004455667', 'shipment_status' => 'in_transit', 'shipped_at' => '2026-11-27 09:10:00', 'delivered_at' => null],
    ];

    public function findByOrder(int $idOrder): ?array
    {
        foreach ($this->shipments as $shipment) {
            if ($shipment['id_order'] === $idOrder) {
                return $shipment;
            }
        }

        return null;
    }
}
