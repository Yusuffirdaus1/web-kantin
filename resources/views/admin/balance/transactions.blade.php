@extends('layouts.app')

@section('title', 'Riwayat Transaksi - ' . $user->name)

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="bi bi-clock-history"></i> Riwayat Transaksi</h2>
                    <p class="text-muted mb-0">{{ $user->name }} ({{ $user->email }})</p>
                </div>
                <a href="{{ route('admin.balance.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Current Balance -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4">
                    <h6 class="text-muted">Saldo Saat Ini</h6>
                    <h3 class="text-success mb-0">Rp {{ number_format($user->balance, 0, ',', '.') }}</h3>
                </div>
                <div class="col-md-4">
                    <h6 class="text-muted">Total Top-up</h6>
                    <h3 class="text-primary mb-0">
                        Rp {{ number_format($transactions->where('type', 'TOP_UP')->sum('amount'), 0, ',', '.') }}
                    </h3>
                </div>
                <div class="col-md-4">
                    <h6 class="text-muted">Total Pengeluaran</h6>
                    <h3 class="text-danger mb-0">
                        Rp {{ number_format(abs($transactions->where('type', 'PURCHASE')->sum('amount')), 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Detail Transaksi</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tipe</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Saldo Sebelum</th>
                            <th class="text-end">Nominal</th>
                            <th class="text-end">Saldo Setelah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($transaction->type == 'TOP_UP')
                                        <span class="badge bg-primary">Top-up</span>
                                    @elseif($transaction->type == 'PURCHASE')
                                        <span class="badge bg-danger">Pembelian</span>
                                    @else
                                        <span class="badge bg-success">Refund</span>
                                    @endif
                                </td>
                                <td>{{ $transaction->description }}</td>
                                <td class="text-end">Rp {{ number_format($transaction->balance_before, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <strong class="{{ $transaction->amount >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->amount >= 0 ? '+' : '' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </strong>
                                </td>
                                <td class="text-end">
                                    <strong>Rp {{ number_format($transaction->balance_after, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada transaksi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
