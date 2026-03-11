<?php

namespace App\Console\Commands;

use App\Models\BalanceTopup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetBalanceTopups extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'balance-topups:reset-all {--approved : Delete only approved records} {--force : Skip confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset all balance topup history records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // First, show what will be deleted
        $query = BalanceTopup::with('user');
        
        if ($this->option('approved')) {
            $query->where('status', 'APPROVED');
        }
        
        $topups = $query->get();
        
        if ($topups->isEmpty()) {
            $this->info('No balance topup records found.');
            return 0;
        }
        
        if ($this->option('approved')) {
            $this->warn('⚠️  WARNING: This will delete APPROVED balance topup history only!');
        } else {
            $this->warn('⚠️  WARNING: This will delete ALL balance topup history!');
        }
        $this->newLine();
        $this->info('Records to be deleted:');
        $this->table(
            ['ID', 'Date', 'User', 'Amount', 'Status', 'Admin'],
            $topups->map(function($t) {
                return [
                    $t->id,
                    $t->created_at->format('d M Y H:i'),
                    $t->user->name,
                    'Rp ' . number_format($t->amount, 0, ',', '.'),
                    $t->status,
                    $t->admin_id ? 'Yes' : 'Pending'
                ];
            })
        );
        
        $this->newLine();
        $this->warn("Total: {$topups->count()} records will be deleted");
        $this->info('Note: User balances will NOT be affected (already processed topups remain in user balance)');
        $this->newLine();
        
        if (!$this->option('force')) {
            if (!$this->confirm('Are you sure you want to proceed?', false)) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }
        
        try {
            $deleteQuery = BalanceTopup::query();
            
            if ($this->option('approved')) {
                $deleteQuery->where('status', 'APPROVED');
            }
            
            $count = $deleteQuery->count();
            $deleteQuery->delete();
            
            $this->info("✅ Deleted {$count} balance topup records successfully!");
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to reset topups: ' . $e->getMessage());
            return 1;
        }
    }
}
