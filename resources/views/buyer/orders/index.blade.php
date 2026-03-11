@extends('layouts.app')

@section('title', 'My Orders - Cupstore')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-box-seam"></i> My Orders</h2>
        </div>
    </div>

    <!-- Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <form method="GET" action="{{ route('buyer.orders.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">All Status</option>
                            <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                            <option value="WAITING_SELLER_CONFIRMATION" {{ request('status') == 'WAITING_SELLER_CONFIRMATION' ? 'selected' : '' }}>Waiting Confirmation</option>
                            <option value="PROCESSING" {{ request('status') == 'PROCESSING' ? 'selected' : '' }}>Processing</option>
                            <option value="READY_OR_SHIPPED" {{ request('status') == 'READY_OR_SHIPPED' ? 'selected' : '' }}>Ready/Shipped</option>
                            <option value="COMPLETED" {{ request('status') == 'COMPLETED' ? 'selected' : '' }}>Completed</option>
                            <option value="REJECTED" {{ request('status') == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                            <option value="CANCELED" {{ request('status') == 'CANCELED' ? 'selected' : '' }}>Canceled</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($orders->count() > 0)
        <div class="row g-3">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <h6 class="mb-1">{{ $order->order_no }}</h6>
                                    <small class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Store</small>
                                    <strong>{{ $order->store->name }}</strong>
                                </div>
                                <div class="col-md-2">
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
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted d-block">Total</small>
                                    <strong class="text-primary">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong>
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row mt-4">
            <div class="col-12">
                {{ $orders->links() }}
            </div>
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="bi bi-inbox"></i> No orders found.
        </div>
    @endif
</div>
@endsection
