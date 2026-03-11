@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">Dashboard Seller</h1>
            <p class="text-muted mb-0">
                <i class="bi bi-shop"></i> Toko: <strong>{{ $myStore->name }}</strong>
                @if(!$myStore->is_active)
                    <span class="badge bg-warning ms-2">Tidak Aktif</span>
                @endif
            </p>
        </div>
        <div class="btn-group">
            <a href="{{ route('seller.stores.edit', $myStore) }}" class="btn btn-outline-secondary">
                <i class="bi bi-gear"></i> Edit Toko
            </a>
            <a href="{{ route('seller.stores.products.index', $myStore) }}" class="btn btn-primary">
                <i class="bi bi-box-seam"></i> Kelola Produk
            </a>
        </div>
    </div>
    
    <!-- Balance Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white py-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="text-white-50 mb-2">Saldo Anda</h6>
                            <h2 class="mb-0">Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}</h2>
                            <small class="text-white-50">Dari penghasilan toko yang sudah completed</small>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('seller.withdrawals.index') }}" class="btn btn-light btn-lg">
                                <i class="bi bi-cash-stack"></i> Tarik Saldo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Revenue Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Today's Revenue</h6>
                            <h3 class="mb-0">Rp {{ number_format($revenueToday, 0, ',', '.') }}</h3>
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
                            <h6 class="text-muted mb-1">This Week</h6>
                            <h3 class="mb-0">Rp {{ number_format($revenueThisWeek, 0, ',', '.') }}</h3>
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
                            <h6 class="text-muted mb-1">This Month</h6>
                            <h3 class="mb-0">Rp {{ number_format($revenueThisMonth, 0, ',', '.') }}</h3>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-calendar-month fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Order Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-bag-check fs-1 text-secondary mb-2"></i>
                    <h4 class="mb-0">{{ $totalOrders }}</h4>
                    <small class="text-muted">Total Orders</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-hourglass-split fs-1 text-warning mb-2"></i>
                    <h4 class="mb-0">{{ $pendingOrders }}</h4>
                    <small class="text-muted">Waiting Confirmation</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle fs-1 text-success mb-2"></i>
                    <h4 class="mb-0">{{ $completedOrders }}</h4>
                    <small class="text-muted">Completed</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam fs-1 text-primary mb-2"></i>
                    <h4 class="mb-0">{{ $activeProducts }}</h4>
                    <small class="text-muted">Active Products</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Kantin Monitoring - Orders by Break Time (Today) -->
    <div class="card mb-4 border-warning">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="bi bi-clock-history"></i> 
                Monitor Pesanan Hari Ini - Per Jam Istirahat
                <span class="badge bg-dark">{{ now()->format('d M Y') }}</span>
            </h5>
        </div>
        <div class="card-body">
            @if($todayOrdersByBreak->isEmpty())
                <div class="text-center text-muted py-4">
                    <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>
                    <p class="mb-0">Belum ada pesanan hari ini</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach(['istirahat_1', 'istirahat_2'] as $breakTime)
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">
                                        <i class="bi bi-alarm"></i> 
                                        {{ $breakTime == 'istirahat_1' ? 'Istirahat Ke-1 (09:30 - 10:00)' : 'Istirahat Ke-2 (12:00 - 12:30)' }}
                                        @if($todayOrdersByBreak->has($breakTime))
                                            <span class="badge bg-warning text-dark float-end">
                                                {{ $todayOrdersByBreak[$breakTime]->count() }} Pesanan
                                            </span>
                                        @endif
                                    </h6>
                                </div>
                                <div class="card-body p-2">
                                    @if($todayOrdersByBreak->has($breakTime))
                                        <div class="list-group list-group-flush">
                                            @foreach($todayOrdersByBreak[$breakTime] as $order)
                                                <div class="list-group-item p-2">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div class="flex-grow-1">
                                                            <strong class="d-block">{{ $order->order_no }}</strong>
                                                            <small class="text-muted">
                                                                <i class="bi bi-person"></i> {{ $order->buyer->name }}
                                                            </small>
                                                            <div class="mt-1">
                                                                @php
                                                                    $statusConfig = [
                                                                        'WAITING_SELLER_CONFIRMATION' => ['class' => 'warning', 'text' => 'Menunggu Konfirmasi'],
                                                                        'PROCESSING' => ['class' => 'info', 'text' => 'Sedang Diproses'],
                                                                        'READY_OR_SHIPPED' => ['class' => 'success', 'text' => 'Siap Diambil'],
                                                                    ][$order->status] ?? ['class' => 'secondary', 'text' => $order->status];
                                                                @endphp
                                                                <span class="badge bg-{{ $statusConfig['class'] }}">
                                                                    {{ $statusConfig['text'] }}
                                                                </span>
                                                            </div>
                                                            <small class="text-muted d-block mt-1">
                                                                {{ $order->items->count() }} item - 
                                                                Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                                            </small>
                                                        </div>
                                                        <div>
                                                            <a href="{{ route('seller.orders.show', $order) }}" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-3">
                                            <i class="bi bi-inbox"></i> Belum ada pesanan
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    
    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Orders</h5>
            <a href="{{ route('seller.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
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
                                <td>
                                    <strong>{{ $order->order_number }}</strong>
                                </td>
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
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">
                                        {{ str_replace('_', ' ', $order->status) }}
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
            @else
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                    <p>No orders yet</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
let previousData = null;

// HTTP Polling - check for updates every 10 seconds
function checkForUpdates() {
    fetch('{{ route('seller.api.check-updates') }}')
        .then(response => response.json())
        .then(data => {
            if (previousData === null) {
                // First load, just store data
                previousData = data;
                return;
            }
            
            // Check if there are changes
            let hasChanges = false;
            let message = '';
            
            // Check pending orders
            if (data.pending_orders > previousData.pending_orders) {
                hasChanges = true;
                const diff = data.pending_orders - previousData.pending_orders;
                message += `${diff} pesanan baru menunggu konfirmasi! `;
            }
            
            // Check today's orders by break time
            if (data.today_orders.istirahat_1 > previousData.today_orders.istirahat_1) {
                hasChanges = true;
                message += `Pesanan baru untuk Istirahat 1! `;
            }
            
            if (data.today_orders.istirahat_2 > previousData.today_orders.istirahat_2) {
                hasChanges = true;
                message += `Pesanan baru untuk Istirahat 2! `;
            }
            
            // If there are changes, show notification and reload
            if (hasChanges) {
                console.log('Changes detected:', message);
                
                // Show browser notification if supported
                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('Pesanan Baru!', {
                        body: message,
                        icon: '/favicon.ico'
                    });
                }
                
                // Reload page after 2 seconds
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            }
            
            previousData = data;
        })
        .catch(error => {
            console.error('Polling error:', error);
        });
}

// Request notification permission on page load
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}

// Start polling every 10 seconds
setInterval(checkForUpdates, 10000);

// Initial check after 5 seconds
setTimeout(checkForUpdates, 5000);

console.log('HTTP Polling aktif - Checking for updates every 10 seconds');
</script>
@endpush
@endsection
