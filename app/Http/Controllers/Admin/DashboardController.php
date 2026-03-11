<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\Withdrawal;
use App\Models\BalanceTopup;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Platform statistics
        $totalUsers = User::count();
        $totalSellers = User::where('role', 'seller')->count();
        $totalBuyers = User::where('role', 'buyer')->count();
        
        $totalStores = Store::count();
        $activeStores = Store::where('is_active', true)->count();
        
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'COMPLETED')->count();
        $pendingOrders = Order::whereIn('status', ['PENDING', 'WAITING_SELLER_CONFIRMATION'])->count();
        
        // Platform Revenue from Withdrawal Fees (2%) + Topup Admin Fee (Rp 1.000)
        $todayWithdrawals = Withdrawal::where('status', 'APPROVED')
            ->whereDate('updated_at', today())
            ->sum('amount');
        $todayWithdrawalFee = round($todayWithdrawals * 0.02);
        
        $todayTopupCount = BalanceTopup::where('status', 'APPROVED')
            ->whereDate('updated_at', today())
            ->count();
        $todayTopupFee = $todayTopupCount * 1000;
        
        $todayRevenue = $todayWithdrawalFee + $todayTopupFee;
        
        $thisMonthWithdrawals = Withdrawal::where('status', 'APPROVED')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('amount');
        $thisMonthWithdrawalFee = round($thisMonthWithdrawals * 0.02);
        
        $thisMonthTopupCount = BalanceTopup::where('status', 'APPROVED')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();
        $thisMonthTopupFee = $thisMonthTopupCount * 1000;
        
        $thisMonthRevenue = $thisMonthWithdrawalFee + $thisMonthTopupFee;
        
        $totalWithdrawals = Withdrawal::where('status', 'APPROVED')->sum('amount');
        $totalWithdrawalFee = round($totalWithdrawals * 0.02);
        
        $totalTopupCount = BalanceTopup::where('status', 'APPROVED')->count();
        $totalTopupFee = $totalTopupCount * 1000;
        
        $totalRevenue = $totalWithdrawalFee + $totalTopupFee;
        
        // Withdrawal statistics
        $pendingWithdrawals = Withdrawal::where('status', 'PENDING')->count();
        $pendingWithdrawalsTotal = Withdrawal::where('status', 'PENDING')->sum('amount');
        
        // Recent orders
        $recentOrders = Order::with(['buyer', 'store'])
            ->latest()
            ->limit(10)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSellers',
            'totalBuyers',
            'totalStores',
            'activeStores',
            'totalProducts',
            'activeProducts',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'todayRevenue',
            'thisMonthRevenue',
            'totalRevenue',
            'recentOrders',
            'pendingWithdrawals',
            'pendingWithdrawalsTotal'
        ));
    }
}
