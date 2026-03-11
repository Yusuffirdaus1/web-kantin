<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * List all stores
     */
    public function index(Request $request)
    {
        $query = Store::with('seller')->withCount('products');
        
        // Filter by status
        if ($request->filled('status')) {
            $isActive = $request->status === 'active';
            $query->where('is_active', $isActive);
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('seller', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }
        
        $stores = $query->latest()->paginate(20);
        
        return view('admin.stores.index', compact('stores'));
    }
    
    /**
     * Show create form
     */
    public function create()
    {
        $sellers = User::where('role', 'seller')->orderBy('name')->get();
        return view('admin.stores.create', compact('sellers'));
    }
    
    /**
     * Store new store
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'seller_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);
        
        // Verify seller role
        $seller = User::find($validated['seller_id']);
        if ($seller->role !== 'seller') {
            return back()->withInput()->with('error', 'Selected user is not a seller!');
        }
        
        Store::create([
            'seller_id' => $validated['seller_id'],
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);
        
        return redirect()->route('admin.stores.index')
            ->with('success', 'Store created successfully!');
    }
    
    /**
     * Show edit form
     */
    public function edit(Store $store)
    {
        $sellers = User::where('role', 'seller')->orderBy('name')->get();
        return view('admin.stores.edit', compact('store', 'sellers'));
    }
    
    /**
     * Update store
     */
    public function update(Request $request, Store $store)
    {
        $validated = $request->validate([
            'seller_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);
        
        // Verify seller role
        $seller = User::find($validated['seller_id']);
        if ($seller->role !== 'seller') {
            return back()->withInput()->with('error', 'Selected user is not a seller!');
        }
        
        $store->update([
            'seller_id' => $validated['seller_id'],
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'is_active' => $validated['is_active'] ?? $store->is_active,
        ]);
        
        return redirect()->route('admin.stores.index')
            ->with('success', 'Store updated successfully!');
    }
    
    /**
     * Toggle store active status
     */
    public function toggleActive(Store $store)
    {
        $store->update(['is_active' => !$store->is_active]);
        
        $status = $store->is_active ? 'activated' : 'deactivated';
        
        return back()->with('success', "Store {$status} successfully!");
    }
}
