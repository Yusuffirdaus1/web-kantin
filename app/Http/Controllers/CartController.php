<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Show cart
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        
        // Get cart grouped by store
        $cartItemsByStore = CartItem::with(['product', 'store'])
            ->where('buyer_id', $userId)
            ->get()
            ->groupBy('store_id');
        
        return view('cart.index', compact('cartItemsByStore'));
    }
    
    /**
     * Add to cart
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);
        
        $product = Product::with('store')->findOrFail($validated['product_id']);
        
        // Check product is active and in stock
        if (!$product->is_active || $product->stock < $validated['qty']) {
            return back()->with('error', 'Produk tidak tersedia atau stok tidak cukup!');
        }
        
        $userId = Auth::id();
        
        // Check if buyer already has items from different store
        $existingCartFromOtherStore = CartItem::where('buyer_id', $userId)
            ->where('store_id', '!=', $product->store_id)
            ->exists();
            
        if ($existingCartFromOtherStore) {
            return back()->with('error', 'Anda hanya bisa pesan dari satu toko. Silakan checkout atau kosongkan keranjang dulu.');
        }
        
        // Add or update cart item
        $cartItem = CartItem::where('buyer_id', $userId)
            ->where('product_id', $product->id)
            ->first();
        
        if ($cartItem) {
            // Update existing cart item: increment qty
            $cartItem->increment('qty', $validated['qty']);
            $cartItem->refresh();
        } else {
            // Create new cart item
            $cartItem = CartItem::create([
                'buyer_id' => $userId,
                'product_id' => $product->id,
                'store_id' => $product->store_id,
                'qty' => $validated['qty'],
            ]);
        }
        
        // Check if total qty exceeds stock
        if ($cartItem->qty > $product->stock) {
            $cartItem->update(['qty' => $product->stock]);
            return back()->with('warning', "Ditambah ke keranjang tapi jumlah disesuaikan dengan stok tersedia ({$product->stock}).");
        }
        
        return back()->with('success', 'Produk ditambah ke keranjang!');
    }
    
    /**
     * Update cart item quantity
     */
    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->buyer_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }
        
        $validated = $request->validate([
            'qty' => 'required|integer|min:1',
        ]);
        
        if ($validated['qty'] > $cartItem->product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia!');
        }
        
        $cartItem->update($validated);
        
        return back()->with('success', 'Keranjang diperbarui!');
    }
    
    /**
     * Remove from cart
     */
    public function destroy(CartItem $cartItem)
    {
        if ($cartItem->buyer_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }
        
        $cartItem->delete();
        
        return back()->with('success', 'Item dihapus dari keranjang!');
    }
    
    /**
     * Clear cart
     */
    public function clear()
    {
        CartItem::where('buyer_id', Auth::id())->delete();
        
        return back()->with('success', 'Keranjang dikosongkan!');
    }
}
