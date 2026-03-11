<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\BalanceTransaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillSellerBalances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:backfill-seller-balances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill seller balances from completed orders that haven\'t credited yet';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to backfill seller balances...');
        
        // Find all COMPLETED orders
        $completedOrders = Order::with('store.seller')
            ->where('status', 'COMPLETED')
            ->get();
        
        if ($completedOrders->isEmpty()) {
            $this->info('No completed orders found.');
            return 0;
        }
        
        $this->info("Found {$completedOrders->count()} completed orders.");
        
        $processedCount = 0;
        $skippedCount = 0;
        
        foreach ($completedOrders as $order) {
            // Check if this order already has a balance transaction
            $hasTransaction = BalanceTransaction::where('related_id', $order->id)
                ->where('related_type', Order::class)
                ->where('type', 'REFUND')
                ->exists();
            
            if ($hasTransaction) {
                $this->warn("Order #{$order->order_number} already has balance transaction. Skipping...");
                $skippedCount++;
                continue;
            }
            
            try {
                DB::transaction(function() use ($order) {
                    $seller = $order->store->seller;
                    $seller->addBalance(
                        $order->grand_total,
                        "Backfill: Penghasilan dari Order #{$order->order_number} - {$order->store->name}",
                        $order
                    );
                });
                
                $this->info("✓ Order #{$order->order_number}: Added Rp " . number_format($order->grand_total, 0, ',', '.') . " to {$order->store->seller->name}");
                $processedCount++;
                
            } catch (\Exception $e) {
                $this->error("✗ Failed to process Order #{$order->order_number}: " . $e->getMessage());
            }
        }
        
        $this->newLine();
        $this->info("Backfill completed!");
        $this->info("Processed: {$processedCount} orders");
        $this->info("Skipped: {$skippedCount} orders (already have balance transaction)");
        
        return 0;
    }
}
