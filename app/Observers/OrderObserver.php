<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Kirim WA hanya kalau status berubah
        if ($order->isDirty('status')) {
            $statusesToNotify = [
                'confirmed', 'cooking', 'ready', 'delivering', 'completed', 'cancelled'
            ];

            if (in_array($order->status, $statusesToNotify)) {
                try {
                    app(WhatsAppService::class)->sendStatusUpdate($order);
                } catch (\Exception $e) {
                    Log::warning('WA status update failed', [
                        'order'  => $order->order_number,
                        'error'  => $e->getMessage(),
                    ]);
                }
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
