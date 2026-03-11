<?php

namespace App\Http\Controllers;

use App\Models\BalanceTopup;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BalanceController extends Controller
{
    /**
     * Show top-up page
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get recent top-up history
        $topups = BalanceTopup::where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();
        
        return view('balance.index', compact('user', 'topups'));
    }
    
    /**
     * Request top-up (for buyers - admin will approve)
     */
    public function request(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10000|max:1000000',
        ]);
        
        $user = Auth::user();
        
        // Create top-up request
        $topup = BalanceTopup::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'status' => 'PENDING',
        ]);
        
        // Notify all admins about new top-up request
        $admins = User::where('role', 'ADMIN')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'balance',
                'title' => 'Permintaan Top-up Baru',
                'message' => $user->name . " mengajukan top-up sebesar Rp " . number_format($validated['amount'], 0, ',', '.') . ". Silakan review dan approve.",
                'icon' => 'bi-wallet2',
                'link' => route('admin.balance.index'),
            ]);
        }
        
        return redirect()->route('balance.index')
            ->with('success', 'Permintaan top-up berhasil dibuat! Menunggu persetujuan admin.');
    }
}
