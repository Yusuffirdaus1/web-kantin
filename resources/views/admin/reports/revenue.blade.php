@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Platform Revenue Report</h1>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="store_id" class="form-label">Store</label>
                    <select class="form-select" id="store_id" name="store_id">
                        <option value="">All Stores</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}" {{ $storeId == $store->id ? 'selected' : '' }}>
                                {{ $store->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="from" class="form-label">From Date</label>
                    <input type="date" class="form-control" id="from" name="from" value="{{ $from }}">
                </div>
                
                <div class="col-md-3">
                    <label for="to" class="form-label">To Date</label>
                    <input type="date" class="form-control" id="to" name="to" value="{{ $to }}">
                </div>
                
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Filter
                    </button>
                    <a href="{{ route('admin.reports.revenue') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Platform Revenue</h6>
                            <h2 class="mb-0 text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-cash-stack fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Completed Orders</h6>
                            <h2 class="mb-0 text-primary">{{ $totalOrders }}</h2>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-bag-check fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Revenue by Store -->
    @if($revenueByStore->count() > 0)
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Revenue by Store</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Store Name</th>
                            <th>Seller</th>
                            <th>Status</th>
                            <th class="text-center">Orders</th>
                            <th class="text-end">Revenue</th>
                            <th class="text-end">Avg Order Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($revenueByStore as $item)
                        <tr>
                            <td><strong>{{ $item->store_name }}</strong></td>
                            <td>{{ $item->seller_name }}</td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $item->order_count }}</td>
                            <td class="text-end">Rp {{ number_format($item->revenue, 0, ',', '.') }}</td>
                            <td class="text-end">
                                Rp {{ number_format($item->revenue / $item->order_count, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3">Total</th>
                            <th class="text-center">{{ $revenueByStore->sum('order_count') }}</th>
                            <th class="text-end">Rp {{ number_format($revenueByStore->sum('revenue'), 0, ',', '.') }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-graph-up fs-1 text-muted d-block mb-3"></i>
            <h4>No revenue data</h4>
            <p class="text-muted">No completed orders found for the selected period</p>
        </div>
    </div>
    @endif
</div>
@endsection
