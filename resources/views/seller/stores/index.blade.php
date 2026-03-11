@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Stores</h1>
        <a href="{{ route('seller.stores.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Create New Store
        </a>
    </div>
    
    @if($stores->count() > 0)
        <div class="row g-4">
            @foreach($stores as $store)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title mb-0">{{ $store->name }}</h5>
                            @if($store->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </div>
                        
                        @if($store->address)
                            <p class="card-text text-muted small">
                                <i class="bi bi-geo-alt"></i> {{ Str::limit($store->address, 80) }}
                            </p>
                        @endif
                        
                        <div class="d-flex gap-2 mb-3">
                            <div class="badge bg-light text-dark">
                                <i class="bi bi-box-seam"></i> {{ $store->products_count }} Products
                            </div>
                        </div>
                        
                        <small class="text-muted">Created {{ $store->created_at->diffForHumans() }}</small>
                    </div>
                    
                    <div class="card-footer bg-white border-top">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('seller.stores.products.index', $store) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-box-seam"></i> Products
                            </a>
                            <a href="{{ route('seller.stores.edit', $store) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                    onclick="confirmDelete('{{ $store->id }}', '{{ $store->name }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        
                        <form id="delete-form-{{ $store->id }}" 
                              action="{{ route('seller.stores.destroy', $store) }}" 
                              method="POST" 
                              style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-shop fs-1 text-muted d-block mb-3"></i>
                <h4>No stores yet</h4>
                <p class="text-muted">Create your first store to start selling</p>
                <a href="{{ route('seller.stores.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create Store
                </a>
            </div>
        </div>
    @endif
</div>

<script>
function confirmDelete(storeId, storeName) {
    if (confirm(`Are you sure you want to delete "${storeName}"? This action cannot be undone.`)) {
        document.getElementById('delete-form-' + storeId).submit();
    }
}
</script>
@endsection
