<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreFrontController extends Controller
{
    /**
     * Landing page / store listing
     */
    public function index()
    {
        $stores = Store::with('seller')
            ->active()
            ->withCount(['products' => function($q) {
                $q->active()->where('stock', '>', 0);
            }])
            ->latest()
            ->paginate(12);
            
        return view('storefront.index', compact('stores'));
    }
    
    /**
     * Show single store with products
     */
    public function show(Store $store, Request $request)
    {
        if (!$store->is_active) {
            abort(404);
        }
        
        // Start with active products only (exclude inactive products from seller)
        $query = $store->products()->where('is_active', true);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }
        
        $products = $query->orderBy('name')->paginate(16)->appends($request->query());
        
        return view('storefront.show', compact('store', 'products'));
    }
}
