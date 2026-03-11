@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Admin Dashboard</h1>
    
    <!-- Revenue Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Today's Revenue</h6>
                            <h3 class="mb-0">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                            <small class="text-muted">Fee penarikan 2% + Top-up Rp 1k</small>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-cash-stack fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">This Month</h6>
                            <h3 class="mb-0">Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }}</h3>
                            <small class="text-muted">Fee penarikan 2% + Top-up Rp 1k</small>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-graph-up-arrow fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Revenue</h6>
                            <h3 class="mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                            <small class="text-muted">Fee penarikan 2% + Top-up Rp 1k</small>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-currency-dollar fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Platform Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-people fs-1 text-primary mb-2"></i>
                    <h4 class="mb-0">{{ $totalUsers }}</h4>
                    <small class="text-muted">Total Users</small>
                    <div class="mt-2">
                        <small class="text-muted d-block">{{ $totalSellers }} Sellers</small>
                        <small class="text-muted d-block">{{ $totalBuyers }} Buyers</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-shop fs-1 text-success mb-2"></i>
                    <h4 class="mb-0">{{ $totalStores }}</h4>
                    <small class="text-muted">Total Stores</small>
                    <div class="mt-2">
                        <small class="text-muted">{{ $activeStores }} Active</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam fs-1 text-info mb-2"></i>
                    <h4 class="mb-0">{{ $totalProducts }}</h4>
                    <small class="text-muted">Total Products</small>
                    <div class="mt-2">
                        <small class="text-muted">{{ $activeProducts }} Active</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-bag-check fs-1 text-warning mb-2"></i>
                    <h4 class="mb-0">{{ $totalOrders }}</h4>
                    <small class="text-muted">Total Orders</small>
                    <div class="mt-2">
                        <small class="text-success d-block">{{ $completedOrders }} Completed</small>
                        <small class="text-warning d-block">{{ $pendingOrders }} Pending</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Links -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-people fs-1"></i>
                        <h6 class="mt-2 mb-0">Manage Users</h6>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="{{ route('admin.stores.index') }}" class="text-decoration-none">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-shop fs-1"></i>
                        <h6 class="mt-2 mb-0">Manage Stores</h6>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="{{ route('admin.balance.index') }}" class="text-decoration-none">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-wallet2 fs-1"></i>
                        <h6 class="mt-2 mb-0">Manage Balance</h6>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-bag-check fs-1"></i>
                        <h6 class="mt-2 mb-0">View Orders</h6>
                    </div>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Second Row Quick Links -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="{{ route('admin.reports.revenue') }}" class="text-decoration-none">
                <div class="card bg-secondary text-white">
                    <div class="card-body text-center">
                        <i class="bi bi-graph-up fs-1"></i>
                        <h6 class="mt-2 mb-0">View Reports</h6>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3">
            <a href="{{ route('admin.withdrawals.index') }}" class="text-decoration-none">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center">
                        <div class="position-relative d-inline-block">
                            <i class="bi bi-cash-stack fs-1"></i>
                            @if($pendingWithdrawals > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                                    {{ $pendingWithdrawals }}
                                </span>
                            @endif
                        </div>
                        <h6 class="mt-2 mb-0">Penarikan Saldo</h6>
                        @if($pendingWithdrawalsTotal > 0)
                            <small class="opacity-75">Pending: Rp {{ number_format($pendingWithdrawalsTotal, 0, ',', '.') }}</small>
                        @endif
                    </div>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Orders</h5>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body">
            @if($recentOrders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Buyer</th>
                                <th>Store</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->order_no }}</strong></td>
                                <td>{{ $order->buyer->name }}</td>
                                <td>{{ $order->store->name }}</td>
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
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                    <p>No orders yet</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
