<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderNumberService
{
    /**
     * Generate unique order number with format: ORD-YYYYMMDD-0001
     *
     * @return string
     */
    public static function generate(): string
    {
        $date = now()->format('Ymd');
        $prefix = "ORD-{$date}-";
        
        // Get last order number for today
        $lastOrder = Order::where('order_no', 'like', $prefix . '%')
            ->orderByDesc('order_no')
            ->lockForUpdate()
            ->first();
        
        if ($lastOrder) {
            // Extract the sequence number and increment
            $lastSequence = (int) substr($lastOrder->order_no, -4);
            $newSequence = $lastSequence + 1;
        } else {
            $newSequence = 1;
        }
        
        return $prefix . str_pad($newSequence, 4, '0', STR_PAD_LEFT);
    }
}
