<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    public function creating(Order $order): void
    {
        $order->order_number = 'ORD-' . now()->timestamp . '-' . random_int(1000, 9999);
    }

    public function updated(Order $order): void
    {
        if ($order->status === 'cancelled') {
            Log::info("Order {$order->order_number} has been cancelled.");
        }
    }

    public function deleted(Order $order): void
    {
        Log::info("Order {$order->order_number} has been deleted. Details: " . json_encode($order->toArray()));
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




// retrieved: بعد جلب النموذج.
// creating: قبل إنشاء النموذج لأول مرة.
// created: بعد إنشاء النموذج لأول مرة.
// updating: قبل تحديث النموذج.
// updated: بعد تحديث النموذج.
// saving: قبل حفظ النموذج (سواء كان إنشاء أو تحديث).
// saved: بعد حفظ النموذج (سواء كان إنشاء أو تحديث).
// deleting: قبل حذف النموذج.
// deleted: بعد حذف النموذج.
// restoring: قبل استعادة نموذج محذوف مبدئياً.
// restored: بعد استعادة نموذج محذوف مبدئياً.
// replicating: عند نسخ نموذج.
// forceDeleted: بعد حذف نموذج بشكل دائم.
