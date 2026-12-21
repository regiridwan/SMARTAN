<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ShipmentBag;

class ShrinkageService
{
    /**
     * Menghitung susut (shrinkage) dan memeriksa apakah melewati toleransi susut komoditas.
     */
    public function evaluateReceiving(Order $order, array $bagReceivingData): array
    {
        $totalPickupKg = 0;
        $totalBuyerKg = 0;
        $hasRejection = false;
        $hasDamage = false;

        foreach ($bagReceivingData as $data) {
            $bag = ShipmentBag::find($data['bag_id']);
            if (!$bag) continue;

            $weightPickup = (float) $bag->weight_pickup_kg;
            $weightBuyer = (float) $data['weight_buyer_kg'];
            $condition = $data['condition']; // GOOD, DAMAGED, REJECTED

            $shrinkageKg = max(0, $weightPickup - $weightBuyer);
            $shrinkagePct = $weightPickup > 0 ? ($shrinkageKg / $weightPickup) * 100 : 0;

            $bag->update([
                'weight_buyer_kg' => $weightBuyer,
                'shrinkage_kg' => $shrinkageKg,
                'condition' => $condition,
            ]);

            $totalPickupKg += $weightPickup;
            $totalBuyerKg += $weightBuyer;

            if ($condition === 'REJECTED') {
                $hasRejection = true;
            }
            if ($condition === 'DAMAGED') {
                $hasDamage = true;
            }
        }

        $totalShrinkageKg = max(0, $totalPickupKg - $totalBuyerKg);
        $totalShrinkagePct = $totalPickupKg > 0 ? ($totalShrinkageKg / $totalPickupKg) * 100 : 0;

        // Ambil toleransi susut dari komoditas item pertama order
        $firstItem = $order->items()->with('harvestStock.commodity')->first();
        $tolerancePct = $firstItem?->harvestStock?->commodity?->shrinkage_tolerance_pct ?? 2.00;

        // Tentukan apakah lanjut COMPLETED atau DISPUTED
        $isDisputed = false;
        $disputeReason = '';

        if ($hasRejection) {
            $isDisputed = true;
            $disputeReason = 'Terdapat item karung/krat yang ditolak (REJECTED) oleh pengepul.';
        } elseif ($totalShrinkagePct > $tolerancePct) {
            $isDisputed = true;
            $disputeReason = sprintf('Persentase susut bobot (%.2f%%) melampaui batas toleransi (%.2f%%).', $totalShrinkagePct, $tolerancePct);
        }

        return [
            'total_pickup_kg' => $totalPickupKg,
            'total_buyer_kg' => $totalBuyerKg,
            'total_shrinkage_kg' => $totalShrinkageKg,
            'total_shrinkage_pct' => $totalShrinkagePct,
            'tolerance_pct' => $tolerancePct,
            'is_disputed' => $isDisputed,
            'dispute_reason' => $disputeReason,
        ];
    }
}
