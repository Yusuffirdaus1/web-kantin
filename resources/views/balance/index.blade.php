@extends('layouts.app')

@section('title', 'Top-Up Saldo - Cupstore')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-wallet2"></i> Saldo Saya</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-primary fw-semibold">Home</a></li>
                    <li class="breadcrumb-item active">Saldo</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Current Balance -->
            <div class="card shadow-sm mb-4 border-success">
                <div class="card-body text-center py-5">
                    <p class="text-muted mb-2">Saldo Tersedia</p>
                    <h1 class="display-4 text-success mb-0">
                        Rp {{ number_format($user->balance, 0, ',', '.') }}
                    </h1>
                </div>
            </div>

            <!-- Top-up Form -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-cash-coin"></i> Request Top-Up Saldo</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('balance.request') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="amount" class="form-label">Jumlah Top-Up <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control form-control-lg @error('amount') is-invalid @enderror" 
                                   id="amount" 
                                   name="amount" 
                                   placeholder="Masukkan jumlah (min. Rp 10.000)"
                                   min="10000"
                                   max="1000000"
                                   step="1000"
                                   value="{{ old('amount') }}"
                                   required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimal Rp 10.000, Maksimal Rp 1.000.000<br>
                            <span class="text-danger">⚠️ Dikenakan biaya admin Rp 1.000 per transaksi</span></small>
                        </div>

                        <!-- Quick Amount Buttons -->
                        <div class="mb-3">
                            <label class="form-label">Atau pilih nominal:</label>
                            <div class="d-grid gap-2 d-md-flex">
                                <button type="button" class="btn btn-outline-primary" onclick="setAmount(10000)">Rp 10.000</button>
                                <button type="button" class="btn btn-outline-primary" onclick="setAmount(20000)">Rp 20.000</button>
                                <button type="button" class="btn btn-outline-primary" onclick="setAmount(50000)">Rp 50.000</button>
                                <button type="button" class="btn btn-outline-primary" onclick="setAmount(100000)">Rp 100.000</button>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Catatan:</strong> Request top-up akan diproses oleh admin. Hubungi admin untuk pembayaran.<br>
                            <small class="text-danger">⚠️ Biaya admin Rp 1.000 akan dipotong dari saldo yang ditambahkan.</small>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-send"></i> Kirim Request Top-Up
                        </button>
                    </form>
                </div>
            </div>

            <!-- History -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Top-Up</h6>
                </div>
                <div class="card-body">
                    @if($topups->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jumlah</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topups as $topup)
                                    <tr>
                                        <td>{{ $topup->created_at->format('d M Y H:i') }}</td>
                                        <td><strong class="text-primary">Rp {{ number_format($topup->amount, 0, ',', '.') }}</strong></td>
                                        <td>
                                            @php
                                                $statusConfig = [
                                                    'PENDING' => ['class' => 'warning', 'text' => 'Menunggu'],
                                                    'APPROVED' => ['class' => 'success', 'text' => 'Disetujui'],
                                                    'REJECTED' => ['class' => 'danger', 'text' => 'Ditolak'],
                                                ][$topup->status] ?? ['class' => 'secondary', 'text' => $topup->status];
                                            @endphp
                                            <span class="badge bg-{{ $statusConfig['class'] }}">
                                                {{ $statusConfig['text'] }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            <p>Belum ada riwayat top-up</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Info Card -->
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-question-circle"></i> Cara Top-Up</h6>
                </div>
                <div class="card-body">
                    <ol class="mb-0">
                        <li class="mb-2">Masukkan jumlah top-up yang diinginkan</li>
                        <li class="mb-2">Klik tombol "Kirim Request"</li>
                        <li class="mb-2">Hubungi admin untuk pembayaran</li>
                        <li class="mb-2">Admin akan memproses dan menambah saldo Anda</li>
                    </ol>
                </div>
            </div>

            <div class="card shadow-sm mt-3 border-warning">
                <div class="card-header bg-warning">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>Minimal Top-Up:</strong> Rp 10.000</p>
                    <p class="small mb-2"><strong>Maksimal Top-Up:</strong> Rp 1.000.000</p>
                    <p class="small mb-2"><strong>Biaya Admin:</strong> Rp 1.000 /transaksi</p>
                    <p class="small mb-0"><strong>Metode:</strong> Request via admin</p>
                    <hr>
                    <p class="small mb-0 text-danger"><strong>Contoh:</strong><br>
                    Request Rp 50.000 → Saldo ditambah Rp 49.000<br>
                    (dipotong biaya admin Rp 1.000)</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setAmount(amount) {
    document.getElementById('amount').value = amount;
}
</script>
@endsection
