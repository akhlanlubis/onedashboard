@extends('dashboard.partials.layouts.master_auth')

@section('title', 'Reset Password | PT. Farika Riau Perkasa')

@section('content')
    <!-- START -->
    <div>
        <img src="{{ asset('assets/images/auth/login_bg.jpg') }}" alt="Auth Background"
            class="auth-bg light w-full h-full opacity-60 position-absolute top-0">
        <img src="{{ asset('assets/images/auth/auth_bg_dark.jpg') }}" alt="Auth Background" class="auth-bg d-none dark">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100 py-10">
                <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                    <div class="card mx-xxl-8">
                        <div class="card-body py-12 px-8">
                            <img src="{{ asset('assets/images/logo-dark.png') }}" alt="Logo Dark" height="30"
                                class="mb-4 mx-auto d-block">
                            <h6 class="mb-3 mb-8 fw-medium text-center">Create a Strong Password</h6>
                            <form method="POST" action="{{ route('password.store') }}">
                                @csrf
                                <div class="row g-4">
                                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                                    <div class="col-12">
                                        <label for="email" class="form-label">Email :</label>
                                        <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required>

                                       @error('email')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12 password-field-wrapper">
                                        <label for="password" class="form-label">Password :</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>

                                        @error('password')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="password-field-wrapper">
                                        <label for="password_confirmation" class="form-label">Confirm Password :</label>
                                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation"
                                            name="password_confirmation" required>

                                        @error('password_confirmation')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary w-full"
                                        >Reset Password</button>
                                    <p class="mb-0 fw-semibold position-relative text-center fs-12">Return to the? <a
                                            href="{{ route('login') }}" class="text-decoration-underline text-primary">Sign In
                                            here</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                    <p class="position-relative text-center fs-12 mb-0">© 2025 PT. Farika Riau Perkasa. Crafted with ❤️ by IT PT. Farika Riau Perkasa</p>
                </div>
            </div>
        </div>
    </div>
@endsection