<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BalanceTopup;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BalanceController extends Controller
{
    /**
     * Show balance management page
     */
    public function index(Request $request)
    {
        $query = User::query();
        
        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        
        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $query->orderBy('name')->paginate(20);
        
        // Get pending top-up requests
        $pendingTopups = BalanceTopup::with('user')
            ->where('status', 'PENDING')
            ->latest()
            ->get();
        
        // Get recent top-ups
        $recentTopups = BalanceTopup::with(['user', 'admin'])
            ->latest()
            ->take(10)
            ->get();
        
        return view('admin.balance.index', compact('users', 'pendingTopups', 'recentTopups'));
    }
    
    /**
     * Show top-up form
     */
    public function topup(User $user)
    {
        return view('admin.balance.topup', compact('user'));
    }
    
    /**
     * Process top-up
     */
    public function storeTopup(Request $request, User $user)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000',
            'notes' => 'nullable|string|max:500',
        ]);
        
        try {
            DB::transaction(function() use ($user, $validated) {
                // Create top-up record
                $topup = BalanceTopup::create([
                    'user_id' => $user->id,
                    'admin_id' => Auth::id(),
                    'amount' => $validated['amount'],
                    'status' => 'APPROVED',
                    'notes' => $validated['notes'],
                ]);
                
                // Add balance to user
                $user->addBalance(
                    $validated['amount'],
                    'Top-up oleh Admin: ' . Auth::user()->name,
                    $topup
                );
            });
            
            return redirect()->route('admin.balance.index')
                ->with('success', "Saldo berhasil ditambahkan ke {$user->name}! (Rp " . number_format($validated['amount'], 0, ',', '.') . ")");
                
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan saldo: ' . $e->getMessage());
        }
    }
    
    /**
     * Show user transaction history
     */
    public function transactions(User $user)
    {
        $transactions = $user->balanceTransactions()
            ->with('related')
            ->orderByDesc('created_at')
            ->paginate(20);
        
        return view('admin.balance.transactions', compact('user', 'transactions'));
    }
    
    /**
     * Approve top-up request
     */
    public function approveTopup(BalanceTopup $topup)
    {
        if ($topup->status !== 'PENDING') {
            return back()->with('error', 'Request ini sudah diproses!');
        }
        
        try {
            DB::transaction(function() use ($topup) {
                // Calculate admin fee (Rp 1.000)
                $adminFee = 1000;
                $amountAfterFee = $topup->amount - $adminFee;
                
                if ($amountAfterFee <= 0) {
                    throw new \Exception("Jumlah top-up terlalu kecil untuk dipotong biaya admin!");
                }
                
                // Update status and set admin
                $topup->update([
                    'status' => 'APPROVED',
                    'admin_id' => Auth::id(),
                ]);
                
                // Add balance to user (after deducting admin fee)
                $topup->user->addBalance(
                    $amountAfterFee,
                    "Top-up disetujui oleh Admin: " . Auth::user()->name . " (Rp " . number_format($topup->amount, 0, ',', '.') . " - Biaya Admin Rp " . number_format($adminFee, 0, ',', '.') . ")",
                    $topup
                );
                
                // Create notification for user
                Notification::create([
                    'user_id' => $topup->user_id,
                    'type' => 'balance',
                    'title' => 'Top-up Disetujui',
                    'message' => "Top-up Rp " . number_format($topup->amount, 0, ',', '.') . " disetujui. Saldo Anda bertambah Rp " . number_format($amountAfterFee, 0, ',', '.') . " (biaya admin Rp 1.000).",
                    'icon' => 'bi-check-circle',
                    'link' => route('balance.index'),
                ]);
            });
            
            return back()->with('success', "Request top-up berhasil disetujui! Saldo ditambah: Rp " . number_format($topup->amount - 1000, 0, ',', '.'));
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal approve: ' . $e->getMessage());
        }
    }
    
    /**
     * Reject top-up request
     */
    public function rejectTopup(BalanceTopup $topup)
    {
        if ($topup->status !== 'PENDING') {
            return back()->with('error', 'Request ini sudah diproses!');
        }
        
        $topup->update([
            'status' => 'REJECTED',
            'admin_id' => Auth::id(),
        ]);
        
        // Create notification for user
        Notification::create([
            'user_id' => $topup->user_id,
            'type' => 'balance',
            'title' => 'Top-up Ditolak',
            'message' => "Top-up Rp " . number_format($topup->amount, 0, ',', '.') . " ditolak oleh admin.",
            'icon' => 'bi-x-circle',
            'link' => route('balance.index'),
        ]);
        
        return back()->with('success', 'Request top-up ditolak.');
    }
}
