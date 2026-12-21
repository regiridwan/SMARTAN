<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\HarvestStock;
use App\Models\Shipment;
use App\Models\ShipmentBag;
use App\Models\ShipmentLog;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EscrowService
{
    /**
     * Tahan dana pengepul ke escrow saat checkout order baru.
     */
    public function lockEscrowForOrder(Order $order, float $amount): void
    {
        $wallet = Wallet::where('user_id', $order->buyer_id)->lockForUpdate()->first();

        if (!$wallet || $wallet->balance < $amount) {
            throw ValidationException::withMessages([
                'balance' => ['Saldo dompet Anda tidak mencukupi untuk melakukan pemesanan (Escrow). Saldo saat ini: Rp ' . number_format($wallet->balance ?? 0, 0, ',', '.')]
            ]);
        }

        // Kurangi balance utama, tambah escrow_balance
        $wallet->balance -= $amount;
        $wallet->escrow_balance += $amount;
        $wallet->save();

        WalletTransaction::create([
            'id' => (string) Str::uuid(),
            'wallet_id' => $wallet->id,
            'type' => 'DEBIT',
            'amount' => $amount,
            'description' => 'Penahanan dana (Escrow) untuk Order #' . substr($order->id, 0, 8),
            'reference_id' => $order->id,
        ]);
    }

    /**
     * Cairkan dana escrow ke available_balance petani & kurir saat order COMPLETED.
     */
    public function releaseEscrow(Order $order, float $goodsAmount, float $shippingFee, string $farmerId, string $driverId): void
    {
        $buyerWallet = Wallet::where('user_id', $order->buyer_id)->lockForUpdate()->first();
        if ($buyerWallet) {
            $buyerWallet->escrow_balance -= ($goodsAmount + $shippingFee);
            $buyerWallet->save();
        }

        // 1. Cairkan ke Petani
        $farmerWallet = Wallet::firstOrCreate(['user_id' => $farmerId], ['balance' => 0, 'escrow_balance' => 0]);
        $farmerWallet->balance += $goodsAmount;
        $farmerWallet->save();

        WalletTransaction::create([
            'id' => (string) Str::uuid(),
            'wallet_id' => $farmerWallet->id,
            'type' => 'CREDIT',
            'amount' => $goodsAmount,
            'description' => 'Pencairan hasil panen untuk Order #' . substr($order->id, 0, 8),
            'reference_id' => $order->id,
        ]);

        // 2. Cairkan ke Pengantar (Kurir)
        $driverWallet = Wallet::firstOrCreate(['user_id' => $driverId], ['balance' => 0, 'escrow_balance' => 0]);
        $driverWallet->balance += $shippingFee;
        $driverWallet->save();

        WalletTransaction::create([
            'id' => (string) Str::uuid(),
            'wallet_id' => $driverWallet->id,
            'type' => 'CREDIT',
            'amount' => $shippingFee,
            'description' => 'Insentif ongkir pengantaran untuk Order #' . substr($order->id, 0, 8),
            'reference_id' => $order->id,
        ]);
    }

    /**
     * Refund dana escrow kembali ke balance pengepul jika order ditolak atau dispute disetujui admin.
     */
    public function refundEscrow(Order $order, float $amount, string $reason): void
    {
        $buyerWallet = Wallet::where('user_id', $order->buyer_id)->lockForUpdate()->first();
        if ($buyerWallet) {
            $buyerWallet->escrow_balance -= $amount;
            $buyerWallet->balance += $amount;
            $buyerWallet->save();

            WalletTransaction::create([
                'id' => (string) Str::uuid(),
                'wallet_id' => $buyerWallet->id,
                'type' => 'CREDIT',
                'amount' => $amount,
                'description' => 'Refund dana Escrow: ' . $reason . ' (Order #' . substr($order->id, 0, 8) . ')',
                'reference_id' => $order->id,
            ]);
        }
    }
}
