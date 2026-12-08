@extends('backoffice._layouts.main')

@section('content')
    <main class="flex-fill d-flex align-items-center justify-content-center py-5">
        <div class="container w-100" style="max-width: 460px;">
            <div class="text-center mb-4">
                <a href="{{ route('web.home') }}" class="d-inline-flex align-items-center text-decoration-none mb-2">
                    <img src="{{ asset('assets/images/RTCL.svg') }}" alt="Rtcl Logo" height="64" class="me-2">
                    <span class="display-6 fw-bold text-primary">Rtcl</span>
                </a>
                <p class="lead text-secondary fs-6 mb-0">Sign in to access the Rtcl Backoffice Portal</p>
            </div>
            
            <div class="my-3">@include('backoffice._components.notifications')</div>

            <div class="card shadow-sm">
                <form action="" method="POST">
                    @csrf
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold text-secondary">Email Address</label>
                            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold text-secondary">Password</label>
                            <input type="password"
                                class="form-control form-control-lg @error('password') is-invalid @enderror" id="password"
                                name="password" placeholder="Enter your password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-primary btn-lg">Sign In</button>
                        </div>

                        <div class="card-footer bg-white text-center py-3">
                            <small class="text-body-secondary">
                                Administrator accounts are created by an existing administrator.
                            </small>
                        </div>
                </form>
            </div>
        </div>
    </main>
@endsection

@section('page-styles')
    <style>
        body {
            background-color: lavenderblush;
        }
    </style>
@endsection
