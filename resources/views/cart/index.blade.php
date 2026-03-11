@extends('layouts.app')

@section('title', 'Shopping Cart - Cupstore')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-cart3"></i> Shopping Cart</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-primary fw-semibold">Home</a></li>
                    <li class="breadcrumb-item active">Cart</li>
                </ol>
            </nav>
        </div>
    </div>

    @if($cartItemsByStore->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                    <h4 class="mt-3">Your cart is empty</h4>
                    <p class="text-muted">Start shopping to add items to your cart!</p>
                    <a href="{{ route('stores.index') }}" class="btn btn-primary">
                        <i class="bi bi-shop"></i> Browse Stores
                    </a>
                </div>
            </div>
        </div>
    @else
        @foreach($cartItemsByStore as $storeId => $items)
            @php
                $store = $items->first()->store;
                $subtotal = $items->sum(function($item) {
                    return $item->product->price * $item->qty;
                });
            @endphp
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">
                                <i class="bi bi-shop"></i> {{ $store->name }}
                            </h5>
                        </div>
                        <div class="col-auto">
                            <span class="badge bg-light text-dark">{{ $items->count() }} items</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @foreach($items as $item)
                        <div class="row align-items-center border-bottom py-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    @if($item->product->photo_path)
                                        <img src="{{ Storage::url($item->product->photo_path) }}" 
                                             alt="{{ $item->product->name }}"
                                             class="rounded me-3"
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                             style="width: 80px; height: 80px;">
                                            <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <small class="text-muted">Stock: {{ $item->product->stock }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <strong class="text-primary">Rp {{ number_format($item->product->price, 0, ',', '.') }}</strong>
                            </div>
                            <div class="col-md-2">
                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="qty" class="form-control" 
                                               value="{{ $item->qty }}" min="1" max="{{ $item->product->stock }}"
                                               onchange="this.form.submit()">
                                        <span class="input-group-text">pcs</span>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Rp {{ number_format($item->product->price * $item->qty, 0, ',', '.') }}</strong>
                                    <form action="{{ route('cart.destroy', $item) }}" method="POST" 
                                          onsubmit="return confirm('Remove from cart?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="row mt-3">
                        <div class="col-md-8">
                            <a href="{{ route('stores.show', $store) }}" class="btn btn-outline-primary">
                                <i class="bi bi-plus-circle"></i> Add More Items
                            </a>
                        </div>
                        <div class="col-md-4 text-end">
                            <h5>Subtotal: <strong class="text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></h5>
                            <a href="{{ route('checkout.index', ['store_id' => $storeId]) }}" class="btn btn-success mt-2">
                                <i class="bi bi-credit-card"></i> Checkout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="row">
            <div class="col-12 text-end">
                <form action="{{ route('cart.clear') }}" method="POST" 
                      onsubmit="return confirm('Clear entire cart?')" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i> Clear Cart
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
