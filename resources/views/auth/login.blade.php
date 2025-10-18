@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="modern-card" style="max-width: 480px; width: 100%;">
        <div class="p-5">
            <!-- Header -->
            <div class="text-center mb-4">
                <div class="icon-wrapper icon-primary mx-auto mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-house-heart text-white fs-2"></i>
                </div>
                <h1 class="h3 fw-bold text-dark mb-2">Welcome Back</h1>
                <p class="text-muted">Sign in to your Housekeeper Pro account</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                @if (session('status'))
                    <div class="status-success d-flex align-items-center mb-4">
                        <i class="bi bi-info-circle-fill me-3"></i>
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Email Address</label>
                    <div class="position-relative">
                        <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="email" class="form-control-modern ps-5" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Enter your email">
                    </div>
                    @error('email')
                        <div class="text-danger small mt-2 d-flex align-items-center">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Password</label>
                    <div class="position-relative">
                        <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="password" class="form-control-modern ps-5" name="password" required autocomplete="current-password" placeholder="Enter your password">
                    </div>
                    @error('password')
                        <div class="text-danger small mt-2 d-flex align-items-center">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input id="remember_me" type="checkbox" class="form-check-input" name="remember" style="transform: scale(1.2);">
                        <label class="form-check-label fw-semibold" for="remember_me">
                            Remember me
                        </label>
                    </div>
                    <a href="#" class="text-primary text-decoration-none small fw-semibold">Forgot password?</a>
                </div>

                <button class="btn-modern w-100 mb-4" type="submit">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Sign In
                </button>
            </form>

            <!-- Demo Accounts -->
            <div class="border-top pt-4">
                <h6 class="fw-semibold text-dark mb-3">Demo Accounts</h6>
                <div class="row g-2">
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: var(--gray-50);">
                            <div class="icon-wrapper icon-primary me-3" style="width: 32px; height: 32px;">
                                <i class="bi bi-shield-check text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">Admin</div>
                                <div class="text-muted small">admin@example.com / password</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: var(--gray-50);">
                            <div class="icon-wrapper icon-success me-3" style="width: 32px; height: 32px;">
                                <i class="bi bi-building text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">Property Owner</div>
                                <div class="text-muted small">owner@example.com / password</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 rounded-3" style="background: var(--gray-50);">
                            <div class="icon-wrapper icon-warning me-3" style="width: 32px; height: 32px;">
                                <i class="bi bi-person-badge text-white"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">Housekeeper</div>
                                <div class="text-muted small">hk1@example.com / password</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
