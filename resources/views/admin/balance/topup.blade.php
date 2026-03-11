@extends('layouts.app')

@section('title', 'Top-up Saldo - ' . $user->name)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-wallet2"></i> Top-up Saldo User</h5>
                </div>
                <div class="card-body">
                    <!-- User Info -->
                    <div class="alert alert-info">
                        <h6 class="mb-2">Informasi User:</h6>
                        <p class="mb-1"><strong>Nama:</strong> {{ $user->name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                        <p class="mb-1"><strong>Role:</strong> 
                            <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : ($user->role == 'seller' ? 'warning' : 'info') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </p>
                        <p class="mb-0">
                            <strong>Saldo Saat Ini:</strong> 
                            <span class="text-success fs-5">Rp {{ number_format($user->balance, 0, ',', '.') }}</span>
                        </p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Top-up Form -->
                    <form action="{{ route('admin.balance.store-topup', $user) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nominal Top-up <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" 
                                       value="{{ old('amount') }}" min="1000" step="1000" placeholder="Masukkan nominal" required>
                            </div>
                            @error('amount')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Minimal top-up: Rp 1.000</div>
                        </div>

                        <!-- Quick Amount Buttons -->
                        <div class="mb-3">
                            <label class="form-label">Nominal Cepat:</label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setAmount(10000)">Rp 10.000</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setAmount(20000)">Rp 20.000</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setAmount(50000)">Rp 50.000</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setAmount(100000)">Rp 100.000</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setAmount(200000)">Rp 200.000</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setAmount(500000)">Rp 500.000</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                      rows="3" placeholder="Catatan pembayaran cash...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror>
                        </div>

                        <div class="alert alert-warning">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Konfirmasi:</strong> User sudah membayar <strong>CASH</strong> kepada admin dengan nominal sesuai yang diinput.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Konfirmasi Top-up
                            </button>
                            <a href="{{ route('admin.balance.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setAmount(amount) {
    document.querySelector('input[name="amount"]').value = amount;
}
</script>
@endsection
