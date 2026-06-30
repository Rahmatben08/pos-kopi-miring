<?php

namespace App\Observers;

use App\Models\Sale;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Str;

class SaleObserver
{
    /**
     * Handle the Sale "created" event.
     */
    public function created(Sale $sale): void
    {
        if ($sale->status->value === 'recorded') {
            $admins = User::where('role', 'super_admin')->orWhere('role', 'manager')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'id' => Str::uuid(),
                    'user_id' => $admin->id,
                    'type' => 'sale_verification',
                    'title' => 'Penjualan Baru Perlu Diverifikasi',
                    'message' => "{$sale->seller->name} mengajukan penjualan baru senilai Rp " . number_format($sale->total_price, 0, ',', '.'),
                    'is_read' => false,
                ]);
            }
        }
    }

    /**
     * Handle the Sale "updated" event.
     */
    public function updated(Sale $sale): void
    {
        if ($sale->isDirty('status')) {
            if ($sale->status->value === 'paid') {
                Notification::create([
                    'id' => Str::uuid(),
                    'user_id' => $sale->seller_id,
                    'type' => 'sale_verification',
                    'title' => 'Penjualan Diverifikasi',
                    'message' => "Penjualan Anda senilai Rp " . number_format($sale->total_price, 0, ',', '.') . " telah diverifikasi oleh admin.",
                    'is_read' => false,
                ]);
            } elseif ($sale->status->value === 'rejected') {
                Notification::create([
                    'id' => Str::uuid(),
                    'user_id' => $sale->seller_id,
                    'type' => 'sale_verification',
                    'title' => 'Penjualan Ditolak',
                    'message' => "Penjualan Anda senilai Rp " . number_format($sale->total_price, 0, ',', '.') . " ditolak oleh admin.",
                    'is_read' => false,
                ]);
            }
        }
    }

    /**
     * Handle the Sale "deleted" event.
     */
    public function deleted(Sale $sale): void
    {
        //
    }

    /**
     * Handle the Sale "restored" event.
     */
    public function restored(Sale $sale): void
    {
        //
    }

    /**
     * Handle the Sale "force deleted" event.
     */
    public function forceDeleted(Sale $sale): void
    {
        //
    }
}
