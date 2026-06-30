<?php

namespace App\Observers;

use App\Models\ProductReturn;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Str;

class ProductReturnObserver
{
    /**
     * Handle the ProductReturn "created" event.
     */
    public function created(ProductReturn $productReturn): void
    {
        if ($productReturn->status->value === 'pending') {
            $admins = User::where('role', 'super_admin')->orWhere('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'id' => Str::uuid(),
                    'user_id' => $admin->id,
                    'type' => 'return_request',
                    'title' => 'Permintaan Retur Baru',
                    'message' => "{$productReturn->seller->name} mengajukan retur untuk {$productReturn->quantity} pcs {$productReturn->variant->product->name}.",
                    'is_read' => false,
                ]);
            }
        }
    }

    /**
     * Handle the ProductReturn "updated" event.
     */
    public function updated(ProductReturn $productReturn): void
    {
        if ($productReturn->isDirty('status')) {
            $statusTitles = [
                'approved' => 'Retur Disetujui',
                'rejected' => 'Retur Ditolak',
            ];

            if (array_key_exists($productReturn->status->value, $statusTitles)) {
                Notification::create([
                    'id' => Str::uuid(),
                    'user_id' => $productReturn->seller_id,
                    'type' => 'return_request',
                    'title' => $statusTitles[$productReturn->status->value],
                    'message' => "Pengajuan retur Anda untuk {$productReturn->variant->product->name} telah " . ($productReturn->status->value === 'approved' ? 'disetujui' : 'ditolak') . " oleh admin.",
                    'is_read' => false,
                ]);
            }
        }
    }

    /**
     * Handle the ProductReturn "deleted" event.
     */
    public function deleted(ProductReturn $productReturn): void
    {
        //
    }

    /**
     * Handle the ProductReturn "restored" event.
     */
    public function restored(ProductReturn $productReturn): void
    {
        //
    }

    /**
     * Handle the ProductReturn "force deleted" event.
     */
    public function forceDeleted(ProductReturn $productReturn): void
    {
        //
    }
}
