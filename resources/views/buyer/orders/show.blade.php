@extends('layouts.app')

@section('title', 'Order ' . $order->order_no . ' - Cupstore')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-primary fw-semibold">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer.orders.index') }}" class="text-decoration-none text-primary fw-semibold">My Orders</a></li>
                    <li class="breadcrumb-item active">{{ $order->order_no }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Order Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted">Order Number</small>
                            <h5>{{ $order->order_no }}</h5>
                        </div>
                        <div class="col-6 text-end">
                            @php
                                $statusClass = [
                                    'PENDING' => 'warning',
                                    'WAITING_SELLER_CONFIRMATION' => 'info',
                                    'PROCESSING' => 'primary',
                                    'READY_OR_SHIPPED' => 'success',
                                    'COMPLETED' => 'success',
                                    'REJECTED' => 'danger',
                                    'CANCELED' => 'secondary',
                                ][$order->status] ?? 'secondary';
                                
                                $statusLabel = [
                                    'PENDING' => 'Pending',
                                    'WAITING_SELLER_CONFIRMATION' => 'Menunggu Konfirmasi',
                                    'PROCESSING' => 'Diproses',
                                    'READY_OR_SHIPPED' => 'Siap Diambil',
                                    'COMPLETED' => 'Selesai',
                                    'REJECTED' => 'Ditolak',
                                    'CANCELED' => 'Dibatalkan',
                                ][$order->status] ?? $order->status;
                            @endphp
                            <span class="badge bg-{{ $statusClass }} fs-6">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">Store</small>
                            <p><strong>{{ $order->store->name }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Order Date</small>
                            <p>{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    
                    @if($order->break_time)
                    <div class="alert alert-warning">
                        <i class="bi bi-alarm"></i> <strong>Ambil Saat:</strong> 
                        {{ $order->break_time == 'istirahat_1' ? 'Istirahat Ke-1 (09:30 - 10:00)' : 'Istirahat Ke-2 (12:00 - 12:30)' }}
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Pickup Token -->
            @if(in_array($order->status, ['PROCESSING', 'READY_OR_SHIPPED']))
            <div class="card shadow-sm mb-4 border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-ticket-perforated"></i> Token Pengambilan</h5>
                </div>
                <div class="card-body text-center py-5">
                    <p class="text-muted mb-2">Tunjukkan kode ini saat mengambil pesanan:</p>
                    <h1 class="display-1 fw-bold text-success mb-3" style="letter-spacing: 0.5rem;">
                        {{ $order->pickup_token }}
                    </h1>
                    <p class="text-muted">
                        <i class="bi bi-info-circle"></i> 
                        Pastikan kode ini sesuai dengan yang ada di seller
                    </p>
                </div>
            </div>
            @endif

            <!-- Order Items -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Order Items</h6>
                </div>
                <div class="card-body">
                    @foreach($order->items as $item)
                        <div class="row align-items-center border-bottom py-2">
                            <div class="col-6">
                                <strong>{{ $item->product->name }}</strong>
                            </div>
                            <div class="col-2 text-center">
                                {{ $item->qty }} pcs
                            </div>
                            <div class="col-2 text-center">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>
                            <div class="col-2 text-end">
                                <strong>Rp {{ number_format($item->line_total, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    @endforeach

                    <div class="row mt-3">
                        <div class="col-6 offset-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td>Subtotal:</td>
                                    <td class="text-end">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                <tr class="border-top">
                                    <td><strong>Grand Total:</strong></td>
                                    <td class="text-end"><strong class="text-primary">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            @if($order->payment)
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="bi bi-wallet2"></i> Payment Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle"></i> 
                            <strong>PAID</strong> - Sudah dibayar dengan saldo<br>
                            <small>
                                Nominal: <strong>Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</strong><br>
                                Metode: <strong>Saldo Internal</strong><br>
                                Waktu: {{ $order->payment->created_at->format('d M Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Actions -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0">Actions</h6>
                </div>
                <div class="card-body">
                    @if($order->status == 'WAITING_SELLER_CONFIRMATION')
                        <div class="alert alert-info">
                            <i class="bi bi-clock"></i> 
                            <strong>Menunggu Konfirmasi Seller</strong><br>
                            <small>Pesanan sudah dibayar. Menunggu seller untuk konfirmasi dan proses pesanan.</small>
                        </div>
                        
                        @if($order->canBeCanceled())
                            <form action="{{ route('buyer.orders.cancel', $order) }}" method="POST" 
                                  onsubmit="return confirm('Batalkan pesanan ini? Saldo akan dikembalikan ke akun Anda.')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="bi bi-x-circle"></i> Batalkan Pesanan
                                </button>
                            </form>
                        @endif
                    @elseif($order->status == 'READY_OR_SHIPPED')
                        <div class="alert alert-success">
                            <i class="bi bi-bag-check"></i> 
                            <strong>Pesanan Siap Diambil!</strong><br>
                            <small>Silakan datang ke <strong>{{ $order->store->name }}</strong> untuk mengambil pesanan Anda.</small>
                        </div>
                        
                        <form action="{{ route('buyer.orders.confirm-received', $order) }}" method="POST"
                              onsubmit="return confirm('Konfirmasi bahwa Anda sudah mengambil pesanan ini?')">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i> Sudah Diambil
                            </button>
                        </form>
                    @elseif($order->status == 'COMPLETED')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> Pesanan selesai. Terima kasih!
                        </div>
                    @elseif($order->status == 'PROCESSING')
                        <div class="alert alert-info">
                            <i class="bi bi-hourglass-split"></i> Seller sedang menyiapkan pesanan Anda.
                        </div>
                    @elseif($order->status == 'REJECTED')
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle"></i> Pesanan ditolak oleh seller.
                        </div>
                    @elseif($order->status == 'CANCELED')
                        <div class="alert alert-secondary">
                            <i class="bi bi-x-circle"></i> Pesanan dibatalkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
