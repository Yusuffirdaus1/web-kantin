<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class UpdateOrderPickupTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:generate-pickup-tokens';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate pickup tokens for existing orders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orders = Order::whereNull('pickup_token')->get();
        
        if ($orders->isEmpty()) {
            $this->info('No orders without pickup tokens.');
            return;
        }
        
        $this->info("Generating pickup tokens for {$orders->count()} orders...");
        
        foreach ($orders as $order) {
            $order->update(['pickup_token' => Order::generatePickupToken()]);
        }
        
        $this->info('Done!');
    }
}
