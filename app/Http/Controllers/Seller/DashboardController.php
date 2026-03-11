<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $sellerId = Auth::id();
        
        // Get seller store (1 seller = 1 store)
        $myStore = Store::where('seller_id', $sellerId)->first();
        
        // If no store, redirect to create
        if (!$myStore) {
            return redirect()->route('seller.stores.create')
                ->with('info', 'Silakan buat toko Anda terlebih dahulu untuk mulai berjualan.');
        }
        
        $stores = [$myStore->id]; // Keep as array for existing queries
        
        // Revenue metrics
        $revenueToday = Order::whereIn('store_id', $stores)
            ->where('status', 'COMPLETED')
            ->whereDate('created_at', today())
            ->sum('grand_total');
        
        $revenueThisWeek = Order::whereIn('store_id', $stores)
            ->where('status', 'COMPLETED')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('grand_total');
        
        $revenueThisMonth = Order::whereIn('store_id', $stores)
            ->where('status', 'COMPLETED')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('grand_total');
        
        // Order counts
        $totalOrders = Order::whereIn('store_id', $stores)->count();
        $pendingOrders = Order::whereIn('store_id', $stores)
            ->where('status', 'WAITING_SELLER_CONFIRMATION')
            ->count();
        $completedOrders = Order::whereIn('store_id', $stores)
            ->where('status', 'COMPLETED')
            ->count();
        
        // Product stats
        $totalProducts = Product::whereIn('store_id', $stores)->count();
        $activeProducts = Product::whereIn('store_id', $stores)->where('is_active', true)->count();
        
        // Recent orders
        $recentOrders = Order::with(['buyer', 'store'])
            ->whereIn('store_id', $stores)
            ->latest()
            ->limit(10)
            ->get();
        
        // Orders by break time for today (for canteen monitoring)
        $todayOrdersByBreak = Order::with(['buyer', 'store', 'items.product'])
            ->whereIn('store_id', $stores)
            ->whereDate('created_at', today())
            ->whereIn('status', ['WAITING_SELLER_CONFIRMATION', 'PROCESSING', 'READY_OR_SHIPPED'])
            ->orderBy('break_time')
            ->orderBy('created_at')
            ->get()
            ->groupBy('break_time');
        
        return view('seller.dashboard', compact(
            'myStore',
            'revenueToday',
            'revenueThisWeek',
            'revenueThisMonth',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalProducts',
            'activeProducts',
            'recentOrders',
            'todayOrdersByBreak'
        ));
    }
    
    /**
     * API endpoint for HTTP Polling - check for updates
     */
    public function checkUpdates()
    {
        $sellerId = Auth::id();
        $myStore = Store::where('seller_id', $sellerId)->first();
        
        if (!$myStore) {
            return response()->json(['error' => 'No store found'], 404);
        }
        
        // Get pending orders count
        $pendingOrders = Order::where('store_id', $myStore->id)
            ->where('status', 'WAITING_SELLER_CONFIRMATION')
            ->count();
        
        // Get today's orders by break time
        $todayOrders = Order::where('store_id', $myStore->id)
            ->whereDate('created_at', today())
            ->whereIn('status', ['WAITING_SELLER_CONFIRMATION', 'PROCESSING', 'READY_OR_SHIPPED'])
            ->select('break_time', DB::raw('count(*) as count'))
            ->groupBy('break_time')
            ->get()
            ->pluck('count', 'break_time');
        
        return response()->json([
            'pending_orders' => $pendingOrders,
            'today_orders' => [
                'istirahat_1' => $todayOrders->get('istirahat_1', 0),
                'istirahat_2' => $todayOrders->get('istirahat_2', 0),
            ],
            'timestamp' => now()->timestamp,
        ]);
    }
}
