<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Str;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        // status adalah string, bukan Enum
        $statusValue = is_object($order->status) ? $order->status->value : $order->status;

        if ($statusValue === 'pending') {
            $admins = User::where('role', 'super_admin')->orWhere('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'id'      => Str::uuid(),
                    'user_id' => $admin->id,
                    'type'    => 'order_request',
                    'title'   => 'Pesanan Baru',
                    'message' => "{$order->seller->name} membuat pesanan baru senilai Rp " . number_format($order->total_amount, 0, ',', '.'),
                    'is_read' => false,
                ]);
            }
        }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            // status adalah string, bukan Enum
            $statusValue = is_object($order->status) ? $order->status->value : $order->status;

            $statusTitles = [
                'approved'  => 'Pesanan Disetujui',
                'shipped'   => 'Pesanan Dikirim',
                'completed' => 'Pesanan Selesai',
                'cancelled' => 'Pesanan Dibatalkan',
            ];

            if (array_key_exists($statusValue, $statusTitles)) {
                Notification::create([
                    'id'      => Str::uuid(),
                    'user_id' => $order->seller_id,
                    'type'    => 'order_request',
                    'title'   => $statusTitles[$statusValue],
                    'message' => "Status pesanan Anda #ORD-" . str_pad($order->id, 5, '0', STR_PAD_LEFT) . " berubah menjadi " . ucfirst($statusValue) . ".",
                    'is_read' => false,
                ]);
            }
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
