@extends('layouts.app')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">All Orders</a></li>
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
                            <p class="text-muted">{{ $order->buyer->name }} ({{ $order->buyer->email }})</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Store:</strong></p>
                            <p class="text-muted">{{ $order->store->name }}</p>
                            <small class="text-muted">Seller: {{ $order->store->seller->name }}</small>
                        </div>
                    </div>
                    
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
                                    <td>{{ $item->product_name }}</td>
                                    <td>Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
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
            
            <!-- Payment Information -->
            @if($order->payment)
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-wallet2"></i> Payment Information</h5>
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
            @else
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> Belum dibayar
            </div>
            @endif
        </div>
        
        <!-- Order Info Sidebar -->
        <div class="col-md-4">
            <div class="card mb-3">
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
                            <p class="mb-0">Payment completed (Saldo)</p>
                        </div>
                        @endif
                        
                        @if(in_array($order->status, ['PROCESSING', 'READY_OR_SHIPPED', 'COMPLETED']))
                        <div class="timeline-item">
                            <small class="text-muted">{{ $order->updated_at->format('d M Y H:i') }}</small>
                            <p class="mb-0">Order confirmed by seller</p>
                        </div>
                        @endif
                        
                        @if($order->status === 'COMPLETED')
                        <div class="timeline-item">
                            <small class="text-muted">{{ $order->updated_at->format('d M Y H:i') }}</small>
                            <p class="mb-0">Order completed</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100">
                <i class="bi bi-arrow-left"></i> Back to Orders
            </a>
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
