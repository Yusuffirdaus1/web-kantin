<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * List products for a store
     */
    public function index(Store $store)
    {
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        $products = $store->products()
            ->orderBy('name')
            ->paginate(20);
        
        return view('seller.products.index', compact('store', 'products'));
    }
    
    /**
     * Show create form
     */
    public function create(Store $store)
    {
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        return view('seller.products.create', compact('store'));
    }
    
    /**
     * Store new product
     */
    public function store(Request $request, Store $store)
    {
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);
        
        $data = $validated;
        $data['store_id'] = $store->id;
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            try {
                // Ensure products directory exists
                if (!Storage::disk('public')->exists('products')) {
                    Storage::disk('public')->makeDirectory('products');
                }
                
                $data['photo_path'] = $request->file('photo')->store('products', 'public');
            } catch (\Exception $e) {
                return back()->withInput()->with('error', 'Failed to upload photo: ' . $e->getMessage() . '. Please make sure storage is linked (run: php artisan storage:link)');
            }
        }
        
        Product::create($data);
        
        return redirect()->route('seller.stores.products.index', $store)
            ->with('success', 'Product created successfully!');
    }
    
    /**
     * Show edit form
     */
    public function edit(Store $store, Product $product)
    {
        // Verify store belongs to seller
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        // Verify product belongs to this store
        if ($product->store_id !== $store->id) {
            abort(404, 'Product not found in this store.');
        }
        
        return view('seller.products.edit', compact('store', 'product'));
    }
    
    /**
     * Update product
     */
    public function update(Request $request, Store $store, Product $product)
    {
        // Verify store belongs to seller
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        // Verify product belongs to this store
        if ($product->store_id !== $store->id) {
            abort(404, 'Product not found in this store.');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);
        
        $data = $validated;
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            try {
                // Ensure products directory exists
                if (!Storage::disk('public')->exists('products')) {
                    Storage::disk('public')->makeDirectory('products');
                }
                
                // Delete old photo if exists
                if ($product->photo_path && Storage::disk('public')->exists($product->photo_path)) {
                    Storage::disk('public')->delete($product->photo_path);
                }
                
                $data['photo_path'] = $request->file('photo')->store('products', 'public');
            } catch (\Exception $e) {
                return back()->withInput()->with('error', 'Failed to upload photo: ' . $e->getMessage() . '. Please make sure storage is linked (run: php artisan storage:link)');
            }
        }
        
        $product->update($data);
        
        return redirect()->route('seller.stores.products.index', $store)
            ->with('success', 'Product updated successfully!');
    }
    
    /**
     * Delete product
     */
    public function destroy(Store $store, Product $product)
    {
        // Verify store belongs to seller
        if ($store->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this store.');
        }
        
        // Verify product belongs to this store
        if ($product->store_id !== $store->id) {
            abort(404, 'Product not found in this store.');
        }
        
        // Delete photo if exists
        if ($product->photo_path && Storage::disk('public')->exists($product->photo_path)) {
            Storage::disk('public')->delete($product->photo_path);
        }
        
        $product->delete();
        
        return redirect()->route('seller.stores.products.index', $store)
            ->with('success', 'Product deleted successfully!');
    }
}
