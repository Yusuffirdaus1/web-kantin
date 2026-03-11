@extends('layouts.app')

@section('title', 'Manajemen Penarikan Saldo')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2><i class="bi bi-cash-stack"></i> Manajemen Penarikan Saldo</h2>
            <p class="text-muted">Kelola request penarikan saldo dari seller</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Pending Withdrawal Requests -->
    @if($pending->count() > 0)
    <div class="card mb-4 border-warning">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="bi bi-hourglass-split"></i> Request Penarikan Pending 
                <span class="badge bg-dark">{{ $pending->count() }}</span>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal Request</th>
                            <th>Seller</th>
                            <th>Toko</th>
                            <th class="text-end">Jumlah</th>
                            <th>Catatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pending as $withdrawal)
                            <tr>
                                <td>{{ $withdrawal->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <strong>{{ $withdrawal->seller->name }}</strong><br>
                                    <small class="text-muted">{{ $withdrawal->seller->email }}</small>
                                </td>
                                <td>
                                    @if($withdrawal->seller->store)
                                        {{ $withdrawal->seller->store->name }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @php
                                        $fee = round($withdrawal->amount * 0.02);
                                        $netAmount = $withdrawal->amount - $fee;
                                    @endphp
                                    <strong class="text-primary fs-5">Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong><br>
                                    <small class="text-danger">Fee 2%: Rp {{ number_format($fee, 0, ',', '.') }}</small><br>
                                    <small class="text-success">Transfer: Rp {{ number_format($netAmount, 0, ',', '.') }}</small><br>
                                    <small class="text-muted">Saldo: Rp {{ number_format($withdrawal->seller->balance, 0, ',', '.') }}</small>
                                </td>
                                <td>
                                    @if($withdrawal->notes)
                                        <small>{{ $withdrawal->notes }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-success" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#approveModal{{ $withdrawal->id }}">
                                        <i class="bi bi-check-circle"></i> Setujui
                                    </button>
                                    
                                    <button type="button" class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#rejectModal{{ $withdrawal->id }}">
                                        <i class="bi bi-x-circle"></i> Tolak
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Approve Modal -->
                            <div class="modal fade" id="approveModal{{ $withdrawal->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.withdrawals.approve', $withdrawal) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title">Setujui Penarikan</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                @php
                                                    $modalFee = round($withdrawal->amount * 0.02);
                                                    $modalNetAmount = $withdrawal->amount - $modalFee;
                                                @endphp
                                                
                                                <p>Anda akan menyetujui penarikan:</p>
                                                <div class="card bg-light mb-3">
                                                    <div class="card-body">
                                                        <div class="mb-2">
                                                            <strong>Seller:</strong> {{ $withdrawal->seller->name }}<br>
                                                            <small class="text-muted">{{ $withdrawal->seller->email }}</small>
                                                        </div>
                                                        <hr>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Jumlah Penarikan:</span>
                                                            <strong>Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2 text-danger">
                                                            <span>Biaya Platform (2%):</span>
                                                            <strong>- Rp {{ number_format($modalFee, 0, ',', '.') }}</strong>
                                                        </div>
                                                        <hr>
                                                        <div class="d-flex justify-content-between">
                                                            <span class="fw-bold">Transfer ke Seller:</span>
                                                            <strong class="text-success fs-5">Rp {{ number_format($modalNetAmount, 0, ',', '.') }}</strong>
                                                        </div>
                                                        <hr>
                                                        <div class="d-flex justify-content-between">
                                                            <small class="text-muted">Saldo Seller Saat Ini:</small>
                                                            <small class="text-muted">Rp {{ number_format($withdrawal->seller->balance, 0, ',', '.') }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="admin_notes{{ $withdrawal->id }}" class="form-label">Catatan Admin (opsional)</label>
                                                    <textarea class="form-control" 
                                                              id="admin_notes{{ $withdrawal->id }}"
                                                              name="admin_notes" 
                                                              rows="2" 
                                                              placeholder="Misal: Ditransfer ke rekening BCA 123xxx"></textarea>
                                                </div>
                                                
                                                <div class="alert alert-warning">
                                                    <i class="bi bi-exclamation-triangle"></i> 
                                                    Saldo seller akan dikurangi setelah approve. Pastikan Anda sudah transfer dana ke seller!
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success">Setujui & Proses</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal{{ $withdrawal->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.withdrawals.reject', $withdrawal) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Tolak Penarikan</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Anda akan menolak penarikan dari <strong>{{ $withdrawal->seller->name }}</strong> sebesar <strong>Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong></p>
                                                
                                                <div class="mb-3">
                                                    <label for="admin_notes_reject{{ $withdrawal->id }}" class="form-label">Alasan Penolakan</label>
                                                    <textarea class="form-control" 
                                                              id="admin_notes_reject{{ $withdrawal->id }}"
                                                              name="admin_notes" 
                                                              rows="3" 
                                                              placeholder="Berikan alasan penolakan..." 
                                                              required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Request</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Withdrawals -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Penarikan</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Seller</th>
                            <th class="text-end">Jumlah</th>
                            <th>Status</th>
                            <th>Admin</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent as $withdrawal)
                            <tr>
                                <td>{{ $withdrawal->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $withdrawal->seller->name }}</td>
                                <td class="text-end">
                                    @php
                                        $historyFee = round($withdrawal->amount * 0.02);
                                        $historyNetAmount = $withdrawal->amount - $historyFee;
                                    @endphp
                                    <strong class="text-primary">Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong><br>
                                    <small class="text-success">Transfer: Rp {{ number_format($historyNetAmount, 0, ',', '.') }}</small>
                                </td>
                                <td>
                                    @if($withdrawal->status == 'PENDING')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($withdrawal->status == 'APPROVED')
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>{{ $withdrawal->admin ? $withdrawal->admin->name : '-' }}</td>
                                <td>
                                    @if($withdrawal->admin_notes)
                                        <small>{{ $withdrawal->admin_notes }}</small>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada penarikan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
