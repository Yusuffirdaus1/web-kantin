<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\BalanceTransaction;
use App\Models\Withdrawal;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetAllBalances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'balances:reset-all {--force : Skip confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset all user balances, balance transactions, and withdrawal history';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('⚠️  WARNING: This will clear ALL balance-related data!');
        $this->warn('This includes:');
        $this->warn('  - All user balances → 0');
        $this->warn('  - All balance transactions history');
        $this->warn('  - All withdrawal requests');
        $this->newLine();
        $this->info('Note: Orders, products, stores, and users data will NOT be affected.');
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
                $transactionCount = BalanceTransaction::count();
                $withdrawalCount = Withdrawal::count();
                $usersWithBalance = User::where('balance', '>', 0)->count();
                
                $this->info('Starting reset process...');
                
                // 1. Clear all balance transactions
                BalanceTransaction::query()->delete();
                $this->info("✓ Cleared {$transactionCount} balance transactions");
                
                // 2. Clear all withdrawals
                Withdrawal::query()->delete();
                $this->info("✓ Cleared {$withdrawalCount} withdrawal requests");
                
                // 3. Reset all user balances to 0
                User::query()->update(['balance' => 0]);
                $this->info("✓ Reset balance for {$usersWithBalance} users to Rp 0");
            });
            
            $this->newLine();
            $this->info('✅ All balances have been reset successfully!');
            $this->info('You can now start fresh with balance tracking.');
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to reset balances: ' . $e->getMessage());
            return 1;
        }
    }
}
