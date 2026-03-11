<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    /**
     * Show withdrawal page with balance and history
     */
    public function index()
    {
        $seller = Auth::user();
        
        // Get withdrawal history
        $withdrawals = Withdrawal::where('seller_id', $seller->id)
            ->latest()
            ->paginate(20);
        
        return view('seller.withdrawals.index', compact('seller', 'withdrawals'));
    }
    
    /**
     * Request withdrawal
     */
    public function request(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10000',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $seller = Auth::user();
        
        // Check if seller has sufficient balance
        if (!$seller->hasSufficientBalance($validated['amount'])) {
            return back()->with('error', 'Saldo Anda tidak cukup untuk penarikan sejumlah ini!');
        }
        
        // Create withdrawal request
        Withdrawal::create([
            'seller_id' => $seller->id,
            'amount' => $validated['amount'],
            'status' => 'PENDING',
            'notes' => $validated['notes'],
        ]);
        
        // Notify all admins about new withdrawal request
        $admins = User::where('role', 'ADMIN')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'withdrawal',
                'title' => 'Permintaan Penarikan Saldo Baru',
                'message' => $seller->name . " mengajukan penarikan saldo sebesar Rp " . number_format($validated['amount'], 0, ',', '.') . ". Silakan review dan approve.",
                'icon' => 'bi-cash-stack',
                'link' => route('admin.withdrawals.index'),
            ]);
        }
        
        return back()->with('success', 'Request penarikan berhasil dibuat! Menunggu persetujuan admin.');
    }
}
