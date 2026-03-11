<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * List all orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['buyer', 'store', 'payment']);
        
        // Filter by store
        if ($request->filled('store_id')) {
            $query->where('store_id', $request->store_id);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        
        $orders = $query->orderByDesc('created_at')->paginate(20);
        
        // Get all stores for filter
        $stores = Store::orderBy('name')->get();
        
        return view('admin.orders.index', compact('orders', 'stores'));
    }
    
    /**
     * Show order detail
     */
    public function show(Order $order)
    {
        $order->load(['items.product', 'buyer', 'store.seller', 'payment']);
        
        return view('admin.orders.show', compact('order'));
    }
}
