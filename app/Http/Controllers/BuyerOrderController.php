<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BuyerOrderController extends Controller
{
    /**
     * List buyer orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['store', 'payment'])
            ->where('buyer_id', Auth::id());
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $orders = $query->orderByDesc('created_at')->paginate(15);
        
        return view('buyer.orders.index', compact('orders'));
    }
    
    /**
     * Show order detail
     */
    public function show(Order $order)
    {
        // Verify ownership
        if ($order->buyer_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }
        
        $order->load(['items.product', 'store', 'payment']);
        
        return view('buyer.orders.show', compact('order'));
    }
    
    /**
     * Upload payment proof
     */
    public function uploadProof(Request $request, Order $order)
    {
        // Verify ownership
        if ($order->buyer_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }
        
        if (!in_array($order->status, ['PENDING', 'WAITING_SELLER_CONFIRMATION'])) {
            return back()->with('error', 'Tidak dapat upload bukti untuk status pesanan ini.');
        }
        
        $validated = $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'payer_name' => 'nullable|string|max:255',
        ]);
        
        try {
            // Store payment proof
            $path = $request->file('proof')->store('payments', 'public');
            
            // Delete old proof if exists
            if ($order->payment && $order->payment->proof_path) {
                Storage::disk('public')->delete($order->payment->proof_path);
            }
            
            // Create or update payment
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'proof_path' => $path,
                    'payer_name' => $validated['payer_name'] ?? Auth::user()->name,
                    'method' => 'transfer',
                ]
            );
            
            // Update order status
            $order->update(['status' => 'WAITING_SELLER_CONFIRMATION']);
            
            return back()->with('success', 'Bukti pembayaran berhasil diupload!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal upload bukti pembayaran: ' . $e->getMessage());
        }
    }
    
    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        // Verify ownership
        if ($order->buyer_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }
        
        if (!$order->canBeCanceled()) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan pada status ini.');
        }
        
        try {
            DB::beginTransaction();
            
            // Refund balance if already paid
            if ($order->status == 'WAITING_SELLER_CONFIRMATION' && $order->payment) {
                $user = Auth::user();
                $user->addBalance(
                    $order->grand_total,
                    "Refund pembatalan Order #{$order->order_no}",
                    $order
                );
            }
            
            $order->update(['status' => 'CANCELED']);
            
            DB::commit();
            
            return back()->with('success', 'Pesanan berhasil dibatalkan! Saldo dikembalikan.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan pesanan: ' . $e->getMessage());
        }
    }
    
    /**
     * Confirm order received
     */
    public function confirmReceived(Order $order)
    {
        // Verify ownership
        if ($order->buyer_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }
        
        if ($order->status !== 'READY_OR_SHIPPED') {
            return back()->with('error', 'Pesanan belum siap untuk dikonfirmasi.');
        }
        
        DB::beginTransaction();
        
        try {
            // Update order status to completed
            $order->update(['status' => 'COMPLETED']);
            
            // Add balance to seller
            $seller = $order->store->seller;
            $seller->addBalance(
                $order->grand_total,
                "Penghasilan dari pesanan #{$order->order_number}",
                $order
            );
            
            // Create notification for seller
            Notification::create([
                'user_id' => $seller->id,
                'type' => 'ORDER_COMPLETED',
                'title' => 'Order Completed by Buyer',
                'message' => "Pembeli mengkonfirmasi pesanan #{$order->order_number} diterima. Saldo Anda bertambah Rp " . number_format($order->grand_total, 0, ',', '.'),
                'url' => route('seller.orders.show', $order),
            ]);
            
            DB::commit();
            
            return back()->with('success', 'Pesanan selesai! Terima kasih!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengkonfirmasi pesanan: ' . $e->getMessage());
        }
    }
}
