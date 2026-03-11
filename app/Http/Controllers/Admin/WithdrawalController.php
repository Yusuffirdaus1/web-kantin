<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    /**
     * Show pending withdrawal requests
     */
    public function index()
    {
        $pending = Withdrawal::with('seller')
            ->where('status', 'PENDING')
            ->latest()
            ->get();
        
        $recent = Withdrawal::with(['seller', 'admin'])
            ->latest()
            ->take(20)
            ->get();
        
        return view('admin.withdrawals.index', compact('pending', 'recent'));
    }
    
    /**
     * Approve withdrawal
     */
    public function approve(Request $request, Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'PENDING') {
            return back()->with('error', 'Request ini sudah diproses!');
        }
        
        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);
        
        try {
            DB::transaction(function() use ($withdrawal, $validated) {
                // Deduct balance from seller
                $seller = $withdrawal->seller;
                
                if (!$seller->hasSufficientBalance($withdrawal->amount)) {
                    throw new \Exception("Saldo seller tidak cukup!");
                }
                
                $seller->deductBalance(
                    $withdrawal->amount,
                    "Penarikan saldo - Request #{$withdrawal->id}",
                    $withdrawal
                );
                
                // Update withdrawal status
                $withdrawal->update([
                    'status' => 'APPROVED',
                    'admin_id' => Auth::id(),
                    'admin_notes' => $validated['admin_notes'],
                ]);
                
                // Calculate actual received amount (after 2% fee)
                $fee = round($withdrawal->amount * 0.02);
                $netAmount = $withdrawal->amount - $fee;
                
                // Create notification for seller
                Notification::create([
                    'user_id' => $seller->id,
                    'type' => 'withdrawal',
                    'title' => 'Penarikan Disetujui',
                    'message' => "Penarikan Rp " . number_format($withdrawal->amount, 0, ',', '.') . " disetujui. Anda akan menerima Rp " . number_format($netAmount, 0, ',', '.') . " (fee 2%).",
                    'icon' => 'bi-check-circle',
                    'link' => route('seller.withdrawals.index'),
                ]);
            });
            
            return back()->with('success', 'Penarikan disetujui! Transfer dana segera.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal approve: ' . $e->getMessage());
        }
    }
    
    /**
     * Reject withdrawal
     */
    public function reject(Request $request, Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'PENDING') {
            return back()->with('error', 'Request ini sudah diproses!');
        }
        
        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);
        
        $withdrawal->update([
            'status' => 'REJECTED',
            'admin_id' => Auth::id(),
            'admin_notes' => $validated['admin_notes'],
        ]);
                // Create notification for seller
        Notification::create([
            'user_id' => $withdrawal->seller_id,
            'type' => 'withdrawal',
            'title' => 'Penarikan Ditolak',
            'message' => "Penarikan Rp " . number_format($withdrawal->amount, 0, ',', '.') . " ditolak. Alasan: {$validated['admin_notes']}",
            'icon' => 'bi-x-circle',
            'link' => route('seller.withdrawals.index'),
        ]);
                return back()->with('success', 'Penarikan ditolak.');
    }
}
