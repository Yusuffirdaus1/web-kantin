@extends('layouts.app')

@section('title', 'Penarikan Saldo')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-cash-stack"></i> Penarikan Saldo</h2>
            <p class="text-muted">Kelola penghasilan dan penarikan saldo toko Anda</p>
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

    <div class="row">
        <div class="col-md-8">
            <!-- Current Balance -->
            <div class="card shadow-sm mb-4 border-success">
                <div class="card-body text-center py-5">
                    <p class="text-muted mb-2">Saldo Tersedia</p>
                    <h1 class="display-4 text-success mb-0">
                        Rp {{ number_format($seller->balance, 0, ',', '.') }}
                    </h1>
                </div>
            </div>

            <!-- Withdrawal Form -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-cash-coin"></i> Request Penarikan Saldo</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('seller.withdrawals.request') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Penarikan <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control form-control-lg @error('amount') is-invalid @enderror" 
                                   id="amount" 
                                   name="amount" 
                                   placeholder="Masukkan jumlah (min. Rp 10.000)"
                                   min="10000"
                                   max="{{ $seller->balance }}"
                                   step="1000"
                                   value="{{ old('amount') }}"
                                   oninput="calculateWithdrawalFee()"
                                   required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimal Rp 10.000, Maksimal Rp {{ number_format($seller->balance, 0, ',', '.') }}</small>
                        </div>

                        <!-- Fee Breakdown -->
                        <div class="card bg-light mb-3" id="feeBreakdown" style="display: none;">
                            <div class="card-body">
                                <h6 class="card-title mb-3">Rincian Penarikan:</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Jumlah Penarikan:</span>
                                    <strong id="withdrawalAmount">Rp 0</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-danger">
                                    <span>Biaya Platform (2%):</span>
                                    <strong id="platformFee">Rp 0</strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">Yang Anda Terima:</span>
                                    <strong class="text-success fs-5" id="netAmount">Rp 0</strong>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan (opsional)</label>
                            <textarea class="form-control" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Misal: nomor rekening, dll">{{ old('notes') }}</textarea>
                            <small class="text-muted">Informasi rekening atau metode transfer</small>
                        </div>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> 
                            <strong>Biaya Platform:</strong> Setiap penarikan dikenakan biaya administrasi 2% dari jumlah yang ditarik.
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Catatan:</strong> Request penarikan akan diverifikasi dan diproses oleh admin.
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100" {{ $seller->balance < 10000 ? 'disabled' : '' }}>
                            <i class="bi bi-send"></i> Kirim Request Penarikan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Withdrawal History -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Penarikan</h6>
                </div>
                <div class="card-body">
                    @if($withdrawals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th class="text-end">Jumlah</th>
                                        <th>Status</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($withdrawals as $withdrawal)
                                    <tr>
                                        <td>{{ $withdrawal->created_at->format('d M Y H:i') }}</td>
                                        <td class="text-end">
                                            @php
                                                $withdrawalFee = round($withdrawal->amount * 0.02);
                                                $withdrawalNetAmount = $withdrawal->amount - $withdrawalFee;
                                            @endphp
                                            <strong class="text-primary">Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong><br>
                                            <small class="text-danger">Fee: Rp {{ number_format($withdrawalFee, 0, ',', '.') }}</small><br>
                                            <small class="text-success">Diterima: Rp {{ number_format($withdrawalNetAmount, 0, ',', '.') }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $statusConfig = [
                                                    'PENDING' => ['class' => 'warning', 'text' => 'Menunggu'],
                                                    'APPROVED' => ['class' => 'success', 'text' => 'Disetujui'],
                                                    'REJECTED' => ['class' => 'danger', 'text' => 'Ditolak'],
                                                ][$withdrawal->status] ?? ['class' => 'secondary', 'text' => $withdrawal->status];
                                            @endphp
                                            <span class="badge bg-{{ $statusConfig['class'] }}">
                                                {{ $statusConfig['text'] }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($withdrawal->admin_notes)
                                                <small class="text-muted">{{ $withdrawal->admin_notes }}</small>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $withdrawals->links() }}
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            <p>Belum ada riwayat penarikan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Info Card -->
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-question-circle"></i> Cara Penarikan Saldo</h6>
                </div>
                <div class="card-body">
                    <ol class="mb-0">
                        <li class="mb-2">Masukkan jumlah yang ingin ditarik</li>
                        <li class="mb-2">Tambahkan catatan (nomor rekening)</li>
                        <li class="mb-2">Klik "Kirim Request"</li>
                        <li class="mb-2">Admin akan verifikasi dan proses penarikan</li>
                        <li class="mb-2">Dana akan ditransfer ke rekening Anda</li>
                    </ol>
                </div>
            </div>

            <div class="card shadow-sm mt-3 border-warning">
                <div class="card-header bg-warning">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>Minimal Penarikan:</strong> Rp 10.000</p>
                    <p class="small mb-2"><strong>Biaya Admin:</strong> 2% dari jumlah penarikan</p>
                    <p class="small mb-0"><strong>Contoh:</strong> Tarik Rp 100.000, terima Rp 98.000</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function calculateWithdrawalFee() {
    const amount = parseFloat(document.getElementById('amount').value) || 0;
    const feePercentage = 0.02; // 2%
    const fee = Math.round(amount * feePercentage);
    const netAmount = amount - fee;
    
    if (amount >= 10000) {
        document.getElementById('feeBreakdown').style.display = 'block';
        document.getElementById('withdrawalAmount').textContent = 'Rp ' + amount.toLocaleString('id-ID');
        document.getElementById('platformFee').textContent = 'Rp ' + fee.toLocaleString('id-ID');
        document.getElementById('netAmount').textContent = 'Rp ' + netAmount.toLocaleString('id-ID');
    } else {
        document.getElementById('feeBreakdown').style.display = 'none';
    }
}
</script>
@endpush
@endsection
