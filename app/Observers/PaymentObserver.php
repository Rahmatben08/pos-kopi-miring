<?php

namespace App\Observers;

use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Support\Str;

class PaymentObserver
{
    /**
     * Handle the Payment "created" event.
     */
    public function created(Payment $payment): void
    {
        //
    }

    /**
     * Handle the Payment "updated" event.
     */
    public function updated(Payment $payment): void
    {
        if ($payment->isDirty('status')) {
            if ($payment->status->value === 'paid') {
                Notification::create([
                    'id' => Str::uuid(),
                    'user_id' => $payment->seller_id,
                    'type' => 'payment_reminder',
                    'title' => 'Pembayaran Dikonfirmasi',
                    'message' => "Pembayaran Anda senilai Rp " . number_format($payment->amount, 0, ',', '.') . " telah dikonfirmasi lunas.",
                    'is_read' => false,
                ]);
            } elseif ($payment->status->value === 'overdue') {
                Notification::create([
                    'id' => Str::uuid(),
                    'user_id' => $payment->seller_id,
                    'type' => 'payment_reminder',
                    'title' => 'Pembayaran Jatuh Tempo',
                    'message' => "Tagihan pembayaran senilai Rp " . number_format($payment->amount, 0, ',', '.') . " telah melewati batas waktu.",
                    'is_read' => false,
                ]);
            }
        }
    }

    /**
     * Handle the Payment "deleted" event.
     */
    public function deleted(Payment $payment): void
    {
        //
    }

    /**
     * Handle the Payment "restored" event.
     */
    public function restored(Payment $payment): void
    {
        //
    }

    /**
     * Handle the Payment "force deleted" event.
     */
    public function forceDeleted(Payment $payment): void
    {
        //
    }
}
