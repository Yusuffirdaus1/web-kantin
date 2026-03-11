@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Orders</h1>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-5">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select class="form-select" id="status" name="status" onchange="this.form.submit()">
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
                
                <div class="col-md-5">
                    <label for="break_time" class="form-label">Filter by Jam Istirahat</label>
                    <select class="form-select" id="break_time" name="break_time" onchange="this.form.submit()">
                        <option value="">Semua Jam</option>
                        <option value="istirahat_1" {{ request('break_time') == 'istirahat_1' ? 'selected' : '' }}>Istirahat Ke-1</option>
                        <option value="istirahat_2" {{ request('break_time') == 'istirahat_2' ? 'selected' : '' }}>Istirahat Ke-2</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    @if(request()->hasAny(['status', 'break_time']))
                        <a href="{{ route('seller.orders.index') }}" class="btn btn-secondary w-100">
                            <i class="bi bi-x-circle"></i> Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
    
    @if($orders->count() > 0)
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Buyer</th>
                                <th>Store</th>
                                <th>Jam Istirahat</th>
                                <th>Total</th>
                                <th>Payment Proof</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>
                                    <strong>{{ $order->order_no }}</strong>
                                </td>
                                <td>{{ $order->buyer->name }}</td>
                                <td>
                                    @if($order->break_time)
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-clock"></i>
                                            {{ $order->break_time == 'istirahat_1' ? 'Istirahat 1' : 'Istirahat 2' }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $order->store->name }}</td>
                                <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->payment && $order->payment->status === 'PAID')
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> PAID
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="bi bi-clock"></i> PENDING
                                        </span>
                                    @endif
                                </td>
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
                                    <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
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
            {{ $orders->links() }}
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <h4>No orders found</h4>
                <p class="text-muted">Orders from buyers will appear here</p>
            </div>
        </div>
    @endif
</div>
@endsection
