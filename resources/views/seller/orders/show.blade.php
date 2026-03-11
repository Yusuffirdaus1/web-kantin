@extends('layouts.app')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('seller.orders.index') }}">Orders</a></li>
            <li class="breadcrumb-item active">{{ $order->order_no }}</li>
        </ol>
    </nav>
    
    <div class="row">
        <!-- Order Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Order Details</h5>
                    @php
                        $statusClass = [
                            'PENDING' => 'secondary',
                            'WAITING_SELLER_CONFIRMATION' => 'warning',
                            'PROCESSING' => 'info',
                            'READY_OR_SHIPPED' => 'primary',
                            'COMPLETED' => 'success',
                            'REJECTED' => 'danger',
                            'CANCELED' => 'dark'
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
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Order Number:</strong></p>
                            <p class="text-muted">{{ $order->order_no }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Order Date:</strong></p>
                            <p class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Buyer:</strong></p>
                            <p class="text-muted">{{ $order->buyer->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Store:</strong></p>
                            <p class="text-muted">{{ $order->store->name }}</p>
                        </div>
                    </div>
                    
                    @if($order->break_time)
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-clock-history"></i> <strong>Jam Istirahat:</strong> 
                        {{ $order->break_time == 'istirahat_1' ? 'Istirahat Ke-1 (09:30 - 10:00)' : 'Istirahat Ke-2 (12:00 - 12:30)' }}
                    </div>
                    @endif
                    
                    @if(in_array($order->status, ['PROCESSING', 'READY_OR_SHIPPED']))
                    <div class="alert alert-success border border-success" role="alert">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">
                                    <i class="bi bi-ticket-perforated"></i> Token Pengambilan
                                </h6>
                                <small class="text-muted">Verifikasi token ini saat buyer mengambil pesanan</small>
                            </div>
                            <h2 class="mb-0 fw-bold" style="letter-spacing: 0.3rem;">
                                {{ $order->pickup_token }}
                            </h2>
                        </div>
                    </div>
                    @endif
                    
                    <hr>
                    
                    <h6 class="mb-3">Order Items</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($item->line_total, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Grand Total:</th>
                                    <th class="text-end">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Payment Info -->
            @if($order->payment)
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-wallet2"></i> Payment Information</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-success mb-3">
                        <i class="bi bi-check-circle"></i> 
                        <strong>PAID</strong> - Sudah dibayar dengan saldo
                    </div>
                    <p><strong>Nominal:</strong> Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</p>
                    <p><strong>Metode:</strong> {{ $order->payment->payment_method }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">{{ $order->payment->status }}</span></p>
                    <p class="mb-0"><strong>Waktu Pembayaran:</strong> {{ $order->payment->created_at->format('d M Y H:i') }}</p>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    @if($order->status === 'WAITING_SELLER_CONFIRMATION')
                        @if($order->payment && $order->payment->status === 'PAID')
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i> 
                                <strong>Order sudah dibayar!</strong><br>
                                <small>Silakan konfirmasi untuk proses pesanan.</small>
                            </div>
                            
                            <form action="{{ route('seller.orders.confirm', $order) }}" method="POST" class="mb-2">
                                @csrf
                                <button type="submit" class="btn btn-success w-100" onclick="return confirm('Konfirmasi pesanan ini? Stok akan berkurang.')">
                                    <i class="bi bi-check-circle"></i> Konfirmasi Pesanan
                                </button>
                            </form>
                            
                            <form action="{{ route('seller.orders.reject', $order) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Tolak pesanan ini?')">
                                    <i class="bi bi-x-circle"></i> Tolak Pesanan
                                </button>
                            </form>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> Menunggu pembayaran buyer
                            </div>
                        @endif
                    @elseif($order->status === 'PROCESSING')
                        <div class="alert alert-info">
                            <i class="bi bi-hourglass-split"></i> Sedang diproses - siapkan pesanan
                        </div>
                        
                        <form action="{{ route('seller.orders.ready', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Tandai pesanan siap diambil?')">
                                <i class="bi bi-check2-circle"></i> Siap Diambil
                            </button>
                        </form>
                    @elseif($order->status === 'READY_OR_SHIPPED')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> 
                            <strong>Pesanan siap diambil!</strong><br>
                            <small>Menunggu pembeli mengambil pesanan. Anda bisa tandai selesai setelah pembeli mengambil.</small>
                        </div>
                        
                        <form action="{{ route('seller.orders.complete', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Konfirmasi pembeli sudah mengambil pesanan?')">
                                <i class="bi bi-check-circle-fill"></i> Pembeli Sudah Ambil
                            </button>
                        </form>
                    @elseif($order->status === 'COMPLETED')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> Pesanan selesai - sudah diambil pembeli
                        </div>
                    @elseif($order->status === 'REJECTED')
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle"></i> Pesanan ditolak
                        </div>
                    @elseif($order->status === 'CANCELED')
                        <div class="alert alert-secondary">
                            <i class="bi bi-x-circle"></i> Pesanan dibatalkan oleh pembeli
                        </div>
                    @endif
                    
                    <hr>
                    
                    <a href="{{ route('seller.orders.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left"></i> Back to Orders
                    </a>
                </div>
            </div>
            
            <!-- Order Timeline -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0">Order Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <small class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                            <p class="mb-0">Order created</p>
                        </div>
                        
                        @if($order->payment)
                        <div class="timeline-item">
                            <small class="text-muted">{{ $order->payment->created_at->format('d M Y H:i') }}</small>
                            <p class="mb-0">Dibayar dengan saldo ({{ $order->payment->payment_method }})</p>
                        </div>
                        @endif
                        
                        @if(in_array($order->status, ['PROCESSING', 'READY_OR_SHIPPED', 'COMPLETED']))
                        <div class="timeline-item">
                            <small class="text-muted">{{ $order->updated_at->format('d M Y H:i') }}</small>
                            <p class="mb-0">Order confirmed by seller</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline-item {
    padding: 10px 0;
    border-left: 2px solid #dee2e6;
    padding-left: 15px;
    margin-left: 5px;
}
.timeline-item:last-child {
    border-left: none;
}
</style>
@endsection
