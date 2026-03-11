<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\CartItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetAllOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:reset-all {--force : Skip confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset all orders, order items, payments, and cart history';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('⚠️  WARNING: This will delete ALL order-related data!');
        $this->warn('This includes:');
        $this->warn('  - All orders (pending, completed, etc)');
        $this->warn('  - All order items');
        $this->warn('  - All payment records');
        $this->warn('  - All cart items');
        $this->newLine();
        $this->info('Note: Products, stores, users, and balances will NOT be affected.');
        $this->info('Note: Product stock will NOT be restored.');
        $this->newLine();
        
        if (!$this->option('force')) {
            if (!$this->confirm('Are you sure you want to proceed?', false)) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }
        
        try {
            DB::transaction(function() {
                // Count before deletion
                $orderCount = Order::count();
                $orderItemCount = OrderItem::count();
                $paymentCount = Payment::count();
                $cartItemCount = CartItem::count();
                
                $this->info('Starting reset process...');
                
                // 1. Clear all cart items first
                CartItem::query()->delete();
                $this->info("✓ Cleared {$cartItemCount} cart items");
                
                // 2. Clear all order items (must be before orders due to FK)
                OrderItem::query()->delete();
                $this->info("✓ Cleared {$orderItemCount} order items");
                
                // 3. Clear all payments
                Payment::query()->delete();
                $this->info("✓ Cleared {$paymentCount} payment records");
                
                // 4. Clear all orders
                Order::query()->delete();
                $this->info("✓ Cleared {$orderCount} orders");
            });
            
            $this->newLine();
            $this->info('✅ All order history has been reset successfully!');
            $this->info('You can now start fresh with a clean order history.');
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to reset orders: ' . $e->getMessage());
            return 1;
        }
    }
}
