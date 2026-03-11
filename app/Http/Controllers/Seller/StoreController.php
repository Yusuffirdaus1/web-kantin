<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    /**
     * List seller stores (redirect to manage or create)
     */
    public function index()
    {
        $store = Store::where('seller_id', Auth::id())->first();
        
        // If seller already has a store, redirect to manage products
        if ($store) {
            return redirect()->route('seller.stores.products.index', $store)
                ->with('info', 'Anda sudah memiliki toko. Kelola produk Anda di sini.');
        }
        
        // If no store yet, redirect to create form
        return redirect()->route('seller.stores.create')
            ->with('info', 'Silakan buat toko Anda untuk mulai berjualan.');
    }
    
    /**
     * Show create form
     */
    public function create()
    {
        // Check if seller already has a store
        $existingStore = Store::where('seller_id', Auth::id())->first();
        
        if ($existingStore) {
            return redirect()->route('seller.stores.products.index', $existingStore)
                ->with('error', 'Anda sudah memiliki toko. Setiap seller hanya bisa memiliki 1 toko.');
        }
        
        return view('seller.stores.create');
    }
    
    /**
     * Store new store
     */
    public function store(Request $request)
    {
        // Check if seller already has a store
        $existingStore = Store::where('seller_id', Auth::id())->first();
        
        if ($existingStore) {
            return redirect()->route('seller.stores.products.index', $existingStore)
                ->with('error', 'Anda sudah memiliki toko. Setiap seller hanya bisa memiliki 1 toko.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
        ]);
        
        $store = Store::create(array_merge($validated, [
            'seller_id' => Auth::id(),
            'is_active' => true,
        ]));
        
        return redirect()->route('seller.stores.products.index', $store)
            ->with('success', 'Toko berhasil dibuat! Sekarang tambahkan produk Anda.');
    }
    
    /**
     * Show edit form
     */
    public function edit(Store $store)
    {
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        return view('seller.stores.edit', compact('store'));
    }
    
    /**
     * Update store
     */
    public function update(Request $request, Store $store)
    {
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);
        
        $store->update($validated);
        
        return redirect()->route('seller.stores.products.index', $store)
            ->with('success', 'Toko berhasil diupdate!');
    }
    
    /**
     * Delete store (disabled for now - sellers should keep their store)
     */
    public function destroy(Store $store)
    {
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        // Check if store has orders
        if ($store->orders()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus toko yang sudah memiliki riwayat pesanan.');
        }
        
        $store->delete();
        
        return redirect()->route('seller.stores.create')
            ->with('success', 'Toko berhasil dihapus.');
    }
}
