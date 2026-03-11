@extends('layouts.app')

@section('title', $store->name . ' - Cupstore')

@section('content')
<div class="container">
    <!-- Store Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-primary fw-semibold">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('stores.index') }}" class="text-decoration-none text-primary fw-semibold">Stores</a></li>
                    <li class="breadcrumb-item active">{{ $store->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="mb-2">
                                <i class="bi bi-shop text-primary"></i> {{ $store->name }}
                            </h1>
                            <p class="text-muted mb-2">
                                <i class="bi bi-person"></i> Owner: {{ $store->seller->name }}
                            </p>
                            @if($store->address)
                                <p class="text-muted mb-0">
                                    <i class="bi bi-geo-alt"></i> {{ $store->address }}
                                </p>
                            @endif
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="badge bg-success fs-6">
                                <i class="bi bi-check-circle"></i> Active Store
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <form method="GET" action="{{ route('stores.show', $store) }}">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search products by name..." 
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Search</button>
                    @if(request('search'))
                        <a href="{{ route('stores.show', $store) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Products -->
    <div class="row mb-3">
        <div class="col-12">
            <h4>
                <i class="bi bi-box-seam"></i> Products 
                <span class="badge bg-secondary">{{ $products->total() }}</span>
            </h4>
        </div>
    </div>

    @if($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        @if($product->photo_path)
                            <img src="{{ Storage::url($product->photo_path) }}" 
                                 class="card-img-top" alt="{{ $product->name }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                @if($product->stock > 0)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> Available
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle"></i> Out of Stock
                                    </span>
                                @endif
                            </div>
                            
                            <h5 class="card-title">{{ $product->name }}</h5>
                            
                            <div class="mt-auto">
                                <p class="mb-2">
                                    <strong class="text-primary fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-box"></i> Stock: 
                                    <strong class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $product->stock }}
                                    </strong>
                                </p>
                                
                                @auth
                                    @if(auth()->user()->isBuyer())
                                        @if($product->stock > 0)
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="qty" value="1">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary w-100" disabled>
                                                <i class="bi bi-x-circle"></i> Out of Stock
                                            </button>
                                        @endif
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                        <i class="bi bi-box-arrow-in-right"></i> Login to Buy
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-12">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> 
                    @if(request('search'))
                        No products found for "{{ request('search') }}". Try a different search term.
                    @else
                        No products available in this store at the moment.
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
