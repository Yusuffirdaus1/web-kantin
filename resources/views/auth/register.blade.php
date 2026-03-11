@extends('layouts.app')

@section('title', 'Register - Cupstore')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">
                            <i class="bi bi-person-plus text-primary"></i> Register
                        </h2>
                        <p class="text-muted">Create your account to get started!</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required>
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

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Register As</label>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('role') is-invalid @enderror" 
                                               type="radio" 
                                               name="role" 
                                               id="roleBuyer" 
                                               value="buyer" 
                                               {{ old('role', 'buyer') == 'buyer' ? 'checked' : '' }}
                                               required>
                                        <label class="form-check-label" for="roleBuyer">
                                            <i class="bi bi-person"></i> <strong>Buyer</strong>
                                            <br>
                                            <small class="text-muted">Shop from stores</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('role') is-invalid @enderror" 
                                               type="radio" 
                                               name="role" 
                                               id="roleSeller" 
                                               value="seller" 
                                               {{ old('role') == 'seller' ? 'checked' : '' }}
                                               required>
                                        <label class="form-check-label" for="roleSeller">
                                            <i class="bi bi-shop"></i> <strong>Seller</strong>
                                            <br>
                                            <small class="text-muted">Manage stores</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('role')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="bi bi-person-plus"></i> Register
                        </button>

                        <div class="text-center">
                            <p class="mb-0">
                                Already have an account? 
                                <a href="{{ route('login') }}" class="text-decoration-none">
                                    Login here
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
