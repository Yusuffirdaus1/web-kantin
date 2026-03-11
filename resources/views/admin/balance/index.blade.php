@extends('layouts.app')

@section('title', 'Manajemen Saldo User')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2><bi class="bi-wallet2"></bi> Manajemen Saldo User</h2>
            <p class="text-muted">Kelola saldo user dan top-up saldo (pembayaran cash)</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.balance.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="buyer" {{ request('role') == 'buyer' ? 'selected' : '' }}>Buyer</option>
                        <option value="seller" {{ request('role') == 'seller' ? 'selected' : '' }}>Seller</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.balance.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar User & Saldo</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-end">Saldo</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'seller' ? 'warning' : 'info') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <strong class="text-success">Rp {{ number_format($user->balance, 0, ',', '.') }}</strong>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.balance.topup', $user) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-circle"></i> Top-up
                                    </a>
                                    <a href="{{ route('admin.balance.transactions', $user) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-clock-history"></i> Riwayat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Tidak ada data user</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </div>

    <!-- Pending Top-up Requests -->
    @if($pendingTopups->count() > 0)
    <div class="card mt-4 border-warning">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="bi bi-hourglass-split"></i> Request Top-up Pending 
                <span class="badge bg-dark">{{ $pendingTopups->count() }}</span>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal Request</th>
                            <th>User</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingTopups as $topup)
                            <tr>
                                <td>{{ $topup->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <strong>{{ $topup->user->name }}</strong><br>
                                    <small class="text-muted">{{ $topup->user->email }}</small>
                                </td>
                                <td class="text-end">
                                    @php
                                        $adminFee = 1000;
                                        $netAmount = $topup->amount - $adminFee;
                                    @endphp
                                    <strong class="text-primary fs-5">Rp {{ number_format($topup->amount, 0, ',', '.') }}</strong><br>
                                    <small class="text-danger">Biaya admin: Rp {{ number_format($adminFee, 0, ',', '.') }}</small><br>
                                    <small class="text-success">Saldo ditambah: Rp {{ number_format($netAmount, 0, ',', '.') }}</small>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.balance.approve-topup', $topup) }}" method="POST" class="d-inline" 
                                          onsubmit="return confirm('Setujui top-up Rp {{ number_format($topup->amount, 0, ',', '.') }}?\n\nBiaya admin Rp 1.000 akan dipotong.\nSaldo user akan bertambah: Rp {{ number_format($netAmount, 0, ',', '.') }}')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle"></i> Setujui
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.balance.reject-topup', $topup) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Tolak request ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Top-ups -->
    <div class="card mt-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Top-up Terbaru</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>User</th>
                            <th class="text-end">Nominal</th>
                            <th>Status</th>
                            <th>Admin</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTopups as $topup)
                            <tr>
                                <td>{{ $topup->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $topup->user->name }}</td>
                                <td class="text-end">
                                    @if($topup->status == 'APPROVED')
                                        @php
                                            $adminFee = 1000;
                                            $netAmount = $topup->amount - $adminFee;
                                        @endphp
                                        <strong class="text-primary">Rp {{ number_format($topup->amount, 0, ',', '.') }}</strong><br>
                                        <small class="text-success">Ditambah: Rp {{ number_format($netAmount, 0, ',', '.') }}</small>
                                    @else
                                        <strong class="text-success">Rp {{ number_format($topup->amount, 0, ',', '.') }}</strong>
                                    @endif
                                </td>
                                <td>
                                    @if($topup->status == 'PENDING')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($topup->status == 'APPROVED')
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>{{ $topup->admin ? $topup->admin->name : '-' }}</td>
                                <td>{{ $topup->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada top-up</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
