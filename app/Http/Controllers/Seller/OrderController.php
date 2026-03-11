<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * List seller orders
     */
    public function index(Request $request)
    {
        $sellerId = Auth::id();
        
        $query = Order::with(['buyer', 'store', 'payment'])
            ->whereHas('store', function($q) use ($sellerId) {
                $q->where('seller_id', $sellerId);
            });
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by break time (jam istirahat)
        if ($request->filled('break_time')) {
            $query->where('break_time', $request->break_time);
        }
        
        $orders = $query->orderByDesc('created_at')->paginate(20);
        
        // Get seller store (singular - 1 seller = 1 store)
        $myStore = Auth::user()->store;
        
        return view('seller.orders.index', compact('orders', 'myStore'));
    }
    
    /**
     * Show order detail
     */
    public function show(Order $order)
    {
        if ($order->store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }
        
        $order->load(['items.product', 'buyer', 'store', 'payment']);
        
        return view('seller.orders.show', compact('order'));
    }
    
    /**
     * Confirm order and reduce stock (WAITING_SELLER_CONFIRMATION -> PROCESSING)
     */
    public function confirm(Order $order)
    {
        if ($order->store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }
        
        if (!$order->canBeConfirmedBySeller()) {
            return back()->with('error', 'Order cannot be confirmed at this status.');
        }
        
        try {
            DB::transaction(function() use ($order) {
                // Lock the order
                $order = Order::with('items')->lockForUpdate()->find($order->id);
                
                // Check and reduce stock for each item
                foreach ($order->items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    
                    if ($product->stock < $item->qty) {
                        throw new \Exception("Insufficient stock for product: {$product->name}. Available: {$product->stock}, Required: {$item->qty}");
                    }
                    
                    $product->decrement('stock', $item->qty);
                }
                
                // Update order status
                $order->update(['status' => 'PROCESSING']);
                
                // Create notification for buyer
                Notification::create([
                    'user_id' => $order->buyer_id,
                    'type' => 'order',
                    'title' => 'Pesanan Dikonfirmasi',
                    'message' => "Pesanan #{$order->order_no} dari {$order->store->name} sedang diproses.",
                    'icon' => 'bi-check-circle',
                    'link' => route('buyer.orders.show', $order),
                ]);
            });
            
            return back()->with('success', 'Order confirmed and stock reduced!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to confirm order: ' . $e->getMessage());
        }
    }
    
    /**
     * Mark order as ready for pickup/shipped
     */
    public function ready(Order $order)
    {
        if ($order->store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }
        
        if ($order->status !== 'PROCESSING') {
            return back()->with('error', 'Pesanan harus dalam status PROCESSING.');
        }
        
        $order->update(['status' => 'READY_OR_SHIPPED']);
        
        // Create notification for buyer
        Notification::create([
            'user_id' => $order->buyer_id,
            'type' => 'order',
            'title' => 'Pesanan Siap Diambil!',
            'message' => "Pesanan #{$order->order_no} dari {$order->store->name} siap diambil. Token: {$order->pickup_token}",
            'icon' => 'bi-box-seam',
            'link' => route('buyer.orders.show', $order),
        ]);
        
        return back()->with('success', 'Pesanan ditandai siap diambil! Pembeli bisa datang mengambil pesanan.');
    }
    
    /**
     * Reject order
     */
    public function reject(Order $order)
    {
        if ($order->store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }
        
        if (!in_array($order->status, ['PENDING', 'WAITING_SELLER_CONFIRMATION'])) {
            return back()->with('error', 'Pesanan hanya bisa ditolak sebelum diproses.');
        }
        
        $order->update(['status' => 'REJECTED']);
        
        return back()->with('success', 'Pesanan ditolak.');
    }
    
    /**
     * Mark order as completed (buyer picked up)
     */
    public function complete(Order $order)
    {
        if ($order->store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }
        
        if ($order->status !== 'READY_OR_SHIPPED') {
            return back()->with('error', 'Pesanan harus dalam status siap diambil.');
        }
        
        DB::transaction(function() use ($order) {
            // Update order status to completed
            $order->update(['status' => 'COMPLETED']);
            
            // Add earning to seller balance
            $seller = $order->store->seller;
            $seller->addBalance(
                $order->grand_total,
                "Penghasilan dari Order #{$order->order_no} - {$order->store->name}",
                $order
            );
            
            // Create notification for buyer
            Notification::create([
                'user_id' => $order->buyer_id,
                'type' => 'order',
                'title' => 'Pesanan Selesai',
                'message' => "Terima kasih! Pesanan #{$order->order_no} dari {$order->store->name} telah selesai.",
                'icon' => 'bi-check-circle-fill',
                'link' => route('buyer.orders.show', $order),
            ]);
            
            // Create notification for seller (balance added)
            Notification::create([
                'user_id' => $seller->id,
                'type' => 'balance',
                'title' => 'Saldo Bertambah',
                'message' => "Rp " . number_format($order->grand_total, 0, ',', '.') . " dari pesanan #{$order->order_no} masuk ke saldo Anda.",
                'icon' => 'bi-cash-coin',
                'link' => route('seller.withdrawals.index'),
            ]);
        });
        
        return back()->with('success', 'Pesanan selesai! Saldo Anda bertambah Rp ' . number_format($order->grand_total, 0, ',', '.'));
    }
}
