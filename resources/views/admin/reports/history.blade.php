@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Platform Order History</h1>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="store_id" class="form-label">Store</label>
                    <select class="form-select" id="store_id" name="store_id">
                        <option value="">All Stores</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ request('store_id') == $store->id ? 'selected' : '' }}>
                                {{ $store->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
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
                
                <div class="col-md-2">
                    <label for="from" class="form-label">From</label>
                    <input type="date" class="form-control" id="from" name="from" value="{{ request('from') }}">
                </div>
                
                <div class="col-md-2">
                    <label for="to" class="form-label">To</label>
                    <input type="date" class="form-control" id="to" name="to" value="{{ request('to') }}">
                </div>
                
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    @if(request()->hasAny(['store_id', 'status', 'from', 'to']))
                        <a href="{{ route('admin.reports.history') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
    
    <!-- Orders Table -->
    @if($orders->count() > 0)
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Store</th>
                                <th>Seller</th>
                                <th>Buyer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td><strong>{{ $order->order_no }}</strong></td>
                                <td>{{ $order->store->name }}</td>
                                <td>{{ $order->store->seller->name }}</td>
                                <td>{{ $order->buyer->name }}</td>
                                <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                <td>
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
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            {{ $orders->appends(request()->query())->links() }}
        </div>
        
        <!-- Summary -->
        <div class="card mt-3">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <h5>{{ $orders->total() }}</h5>
                        <small class="text-muted">Total Orders</small>
                    </div>
                    <div class="col-md-4">
                        <h5>Rp {{ number_format($orders->sum('grand_total'), 0, ',', '.') }}</h5>
                        <small class="text-muted">Total Value (This Page)</small>
                    </div>
                    <div class="col-md-4">
                        <h5>Rp {{ $orders->count() > 0 ? number_format($orders->avg('grand_total'), 0, ',', '.') : 0 }}</h5>
                        <small class="text-muted">Average Order Value</small>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <h4>No orders found</h4>
                <p class="text-muted">Try adjusting your filters</p>
            </div>
        </div>
    @endif
</div>
@endsection
