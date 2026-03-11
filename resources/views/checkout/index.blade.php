@extends('layouts.app')

@section('title', 'Checkout - Cupstore')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-credit-card"></i> Checkout</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-primary fw-semibold">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-decoration-none text-primary fw-semibold">Cart</a></li>
                    <li class="breadcrumb-item active">Checkout</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-shop"></i> {{ $cartItems->first()->store->name }}</h5>
                </div>
                <div class="card-body">
                    <h6 class="mb-3">Order Items:</h6>
                    @foreach($cartItems as $item)
                        <div class="row align-items-center border-bottom py-2">
                            <div class="col-6">
                                <strong>{{ $item->product->name }}</strong>
                            </div>
                            <div class="col-2 text-center">
                                <span class="badge bg-secondary">{{ $item->qty }} pcs</span>
                            </div>
                            <div class="col-2 text-center">
                                Rp {{ number_format($item->product->price, 0, ',', '.') }}
                            </div>
                            <div class="col-2 text-end">
                                <strong>Rp {{ number_format($item->product->price * $item->qty, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-warning">
                    <h6 class="mb-0"><i class="bi bi-wallet2"></i> Saldo Anda</h6>
                </div>
                <div class="card-body">
                    <h3 class="text-success mb-2">Rp {{ number_format($userBalance, 0, ',', '.') }}</h3>
                    @if($userBalance < $subtotal)
                        <div class="alert alert-danger small mb-0">
                            <i class="bi bi-exclamation-triangle"></i> 
                            <strong>Saldo tidak cukup!</strong><br>
                            Kurang: Rp {{ number_format($subtotal - $userBalance, 0, ',', '.') }}<br>
                            <small>Hubungi admin untuk top-up saldo.</small>
                        </div>
                    @else
                        <div class="alert alert-success small mb-0">
                            <i class="bi bi-check-circle"></i> Saldo cukup untuk checkout
                        </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td>Subtotal:</td>
                            <td class="text-end"><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>Grand Total:</strong></td>
                            <td class="text-end"><strong class="text-primary fs-5">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i> 
                        <strong>Pembayaran Otomatis:</strong><br>
                        Saldo akan terpotong otomatis saat checkout.
                    </div>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="store_id" value="{{ $cartItems->first()->store_id }}">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="bi bi-clock"></i> Pilih Jam Istirahat <span class="text-danger">*</span>
                            </label>
                            <select name="break_time" class="form-select @error('break_time') is-invalid @enderror" required>
                                <option value="">-- Pilih Jam Istirahat --</option>
                                <option value="istirahat_1" {{ old('break_time') == 'istirahat_1' ? 'selected' : '' }}>
                                    Istirahat Ke-1 (09:30 - 10:00)
                                </option>
                                <option value="istirahat_2" {{ old('break_time') == 'istirahat_2' ? 'selected' : '' }}>
                                    Istirahat Ke-2 (12:00 - 12:30)
                                </option>
                            </select>
                            @error('break_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pesanan akan disiapkan untuk jam istirahat yang dipilih</small>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100" {{ $userBalance < $subtotal ? 'disabled' : '' }}>
                            <i class="bi bi-check-circle"></i> 
                            {{ $userBalance < $subtotal ? 'Saldo Tidak Cukup' : 'Checkout & Bayar' }}
                        </button>
                    </form>

                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left"></i> Back to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
