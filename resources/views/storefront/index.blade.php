@extends('layouts.app')

@section('title', 'Browse Stores - Cupstore')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="bg-primary text-white p-5 rounded">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="bi bi-shop"></i> Welcome to Cupstore
                </h1>
                <p class="lead">Discover amazing stores and delicious products from various sellers!</p>
                <p class="mb-0">
                    <i class="bi bi-check-circle"></i> Multiple Stores
                    <i class="bi bi-check-circle ms-3"></i> Fresh Products
                    <i class="bi bi-check-circle ms-3"></i> Easy Shopping
                </p>
            </div>
        </div>
    </div>

    <!-- Stores Grid -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="bi bi-shop-window"></i> Active Stores
                <span class="badge bg-primary">{{ $stores->total() }}</span>
            </h2>
        </div>
    </div>

    @if($stores->count() > 0)
        <div class="row g-4">
            @foreach($stores as $store)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm hover-shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="bi bi-shop text-primary"></i> {{ $store->name }}
                                    </h5>
                                    <small class="text-muted">
                                        <i class="bi bi-person"></i> {{ $store->seller->name }}
                                    </small>
                                </div>
                                @if($store->is_active)
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </div>
                            
                            @if($store->address)
                                <p class="card-text text-muted small mb-3">
                                    <i class="bi bi-geo-alt"></i> {{ Str::limit($store->address, 50) }}
                                </p>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted">
                                    <i class="bi bi-box-seam"></i> 
                                    <strong>{{ $store->products_count }}</strong> products available
                                </span>
                            </div>
                            
                            <a href="{{ route('stores.show', $store) }}" class="btn btn-primary w-100">
                                <i class="bi bi-eye"></i> View Store
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-12">
                {{ $stores->links() }}
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No stores available at the moment. Please check back later!
                </div>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    .hover-shadow {
        transition: box-shadow 0.3s ease;
    }
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }
</style>
@endpush
@endsection
