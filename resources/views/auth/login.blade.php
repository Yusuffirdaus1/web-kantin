@extends('layouts.app')

@section('title', 'Login - Cupstore')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">
                            <i class="bi bi-box-arrow-in-right text-primary"></i> Login
                        </h2>
                        <p class="text-muted">Welcome back! Please login to your account.</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>

                        <div class="text-center">
                            <p class="mb-0">
                                Don't have an account? 
                                <a href="{{ route('register') }}" class="text-decoration-none">
                                    Register here
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Demo Accounts -->
            <div class="card shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">
                        <i class="bi bi-info-circle"></i> Demo Accounts
                    </h6>
                    <div class="small">
                        <p class="mb-2"><strong>Admin:</strong> admin@webkantin.com</p>
                        <p class="mb-2"><strong>Seller:</strong> seller@webkantin.com</p>
                        <p class="mb-2"><strong>Buyer:</strong> buyer@webkantin.com</p>
                        <p class="mb-0 text-muted"><em>Password untuk semua: <strong>password</strong></em></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
