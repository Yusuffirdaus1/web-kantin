<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderNumberService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Show checkout page
     */
    public function index(Request $request)
    {
        $storeId = $request->query('store_id');
        
        if (!$storeId) {
            return redirect()->route('cart.index')->with('error', 'Pilih toko untuk checkout.');
        }
        
        $cartItems = CartItem::with(['product', 'store'])
            ->where('buyer_id', Auth::id())
            ->where('store_id', $storeId)
            ->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }
        
        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->qty;
        });
        
        $user = Auth::user();
        $userBalance = $user->balance;
        
        return view('checkout.index', compact('cartItems', 'subtotal', 'userBalance'));
    }
    
    /**
     * Process checkout
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => 'required|exists:stores,id',
            'break_time' => 'required|in:istirahat_1,istirahat_2',
        ]);
        
        $user = Auth::user();
        $userId = $user->id;
        $storeId = $validated['store_id'];
        
        $cartItems = CartItem::with('product')
            ->where('buyer_id', $userId)
            ->where('store_id', $storeId)
            ->get();
        
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang Anda kosong!');
        }
        
        try {
            DB::beginTransaction();
            
            // Generate order number
            $orderNo = OrderNumberService::generate();
            
            // Calculate totals
            $subtotal = 0;
            $orderItems = [];
            
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;
                
                // Check stock availability (but don't reduce yet - only reduced when seller confirms)
                if ($product->stock < $cartItem->qty) {
                    throw new \Exception("Stok tidak cukup untuk produk: {$product->name}");
                }
                
                $lineTotal = $product->price * $cartItem->qty;
                $subtotal += $lineTotal;
                
                $orderItems[] = [
                    'product_id' => $product->id,
                    'qty' => $cartItem->qty,
                    'price' => $product->price,
                    'line_total' => $lineTotal,
                ];
            }
            
            $grandTotal = $subtotal; // Can add tax/shipping later
            
            // Check user balance
            if (!$user->hasSufficientBalance($grandTotal)) {
                throw new \Exception("Saldo Anda tidak cukup! Saldo: Rp " . number_format($user->balance, 0, ',', '.') . ", Total: Rp " . number_format($grandTotal, 0, ',', '.'));
            }
            
            // Create order with WAITING_SELLER_CONFIRMATION status (already paid)
            $order = Order::create([
                'order_no' => $orderNo,
                'pickup_token' => Order::generatePickupToken(),
                'buyer_id' => $userId,
                'store_id' => $storeId,
                'break_time' => $validated['break_time'],
                'status' => 'WAITING_SELLER_CONFIRMATION',
                'subtotal' => $subtotal,
                'grand_total' => $grandTotal,
            ]);
            
            // Create order items
            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }
            
            // Deduct user balance
            $user->deductBalance(
                $grandTotal,
                "Pembayaran Order #{$orderNo}",
                $order
            );
            
            // Create payment record
            Payment::create([
                'order_id' => $order->id,
                'amount' => $grandTotal,
                'payment_method' => 'BALANCE',
                'status' => 'PAID',
            ]);
            
            // Clear cart for this store
            CartItem::where('buyer_id', $userId)
                ->where('store_id', $storeId)
                ->delete();
            
            DB::commit();
            
            return redirect()->route('buyer.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat dan dibayar dengan saldo! Menunggu konfirmasi seller.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
