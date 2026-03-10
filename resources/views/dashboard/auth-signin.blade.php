@extends('dashboard.partials.layouts.master_auth')

@section('title', 'Sign In| PT. Farika Riau Perkasa')

@section('content')
    <div>
        <img src="{{ asset('assets/images/auth/login_bg.jpg') }}" alt="Auth Background"
            class="auth-bg light w-full h-full opacity-60 position-absolute top-0">
        <img src="{{ asset('assets/images/auth/auth_bg_dark.jpg') }}" alt="Auth Background" class="auth-bg d-none dark">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100 py-10">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card mx-xxl-8">
                        <div class="card-body py-12 px-8">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Dark" height="100"
                                class="mb-4 mx-auto d-block">
                            <h6 class="mb-3 mb-8 fw-medium text-center">Login to Unlock Your Benefits</h6>
                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="row g-4">
                                    <div class="col-12">
                                        <label for="login" class="form-label">NIK or Email <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('login') is-invalid @enderror"
                                            id="login" placeholder="Enter your NIK or email" required name="login"
                                            value="{{ old('login') }}">
                                        @error('login')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="password" class="form-label">
                                            Password <span class="text-danger">*</span>
                                        </label>

                                        <div class="input-group">
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror" id="password"
                                                placeholder="Enter your password" required name="password"
                                                autocomplete="new-password">

                                            <button type="button" class="btn btn-outline-primary" id="togglePassword">
                                                <i class="bi bi-eye" id="iconPassword"></i>
                                            </button>

                                            @error('password')
                                                <span class="invalid-feedback d-block">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="rememberMe"
                                                    name="remember">
                                                <label class="form-check-label" for="rememberMe">Remember me</label>
                                            </div>
                                            <div class="form-text">
                                                @if (Route::has('password.request'))
                                                    <a href="{{ route('password.request') }}"
                                                        class="link link-primary text-muted text-decoration-underline">Forgot
                                                        password?</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-8">
                                        <button type="submit" class="btn btn-primary w-full mb-4">
                                            Sign In <i class="bi bi-box-arrow-in-right ms-1 fs-16"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <div class="text-center">
                            </div>
                        </div>
                    </div>
                    <p class="position-relative text-center fs-12 mb-0">
                        © 2025 PT. Farika Riau Perkasa. Created with ❤️ by IT PT. Farika Riau Perkasa
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const passwordInput = document.getElementById("password");
            const toggleBtn = document.getElementById("togglePassword");
            const icon = document.getElementById("iconPassword");

            toggleBtn.addEventListener("click", function() {
                const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
                passwordInput.setAttribute("type", type);

                icon.classList.toggle("bi-eye");
                icon.classList.toggle("bi-eye-slash");
            });
        });
    </script>

@endsection
