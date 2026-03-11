<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Revenue report
     */
    public function revenue(Request $request)
    {
        // Get all stores
        $stores = Store::orderBy('name')->get();
        
        // Date filters
        $from = $request->input('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->input('to', now()->endOfMonth()->format('Y-m-d'));
        $storeId = $request->input('store_id');
        
        $query = Order::where('status', 'COMPLETED')
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59']);
        
        if ($storeId) {
            $query->where('store_id', $storeId);
        }
        
        $totalRevenue = $query->sum('grand_total');
        $totalOrders = $query->count();
        
        // Revenue by store
        $revenueByStore = Order::selectRaw('store_id, stores.name as store_name, stores.is_active, users.name as seller_name, COUNT(*) as order_count, SUM(grand_total) as revenue')
            ->join('stores', 'orders.store_id', '=', 'stores.id')
            ->join('users', 'stores.seller_id', '=', 'users.id')
            ->where('status', 'COMPLETED')
            ->whereBetween('orders.created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->groupBy('store_id', 'stores.name', 'stores.is_active', 'users.name')
            ->orderByDesc('revenue')
            ->get();
        
        return view('admin.reports.revenue', compact(
            'stores',
            'totalRevenue',
            'totalOrders',
            'revenueByStore',
            'from',
            'to',
            'storeId'
        ));
    }
    
    /**
     * Order history report
     */
    public function history(Request $request)
    {
        $stores = Store::orderBy('name')->get();
        
        $query = Order::with(['buyer', 'store.seller']);
        
        // Filters
        if ($request->filled('store_id')) {
            $query->where('store_id', $request->store_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        
        $orders = $query->orderByDesc('created_at')->paginate(20);
        
        return view('admin.reports.history', compact('orders', 'stores'));
    }
}
