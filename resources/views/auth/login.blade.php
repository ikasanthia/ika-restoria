@extends('layouts.guest.app')

@section('content')
    <!-- Hero Header Start -->
    <div class="container-xxl py-5 bg-dark hero-header mb-5">
        <div class="container my-5 py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-12 text-center">
                    <h1 class="display-3 text-white animated slideInDown">Halaman Login</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center text-uppercase">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item text-white active" aria-current="page">Login</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Header End -->

    <!-- Login Form Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="bg-light rounded p-4 p-sm-5 my-4 shadow-sm border">
                        <div class="text-center mb-4">
                            <h1 class="text-primary ff-secondary fw-normal m-0"><i class="fa fa-utensils me-3"></i>Restoria
                            </h1>
                            <p class="text-muted mt-2">Masuk ke Sistem Restoria</p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <i class="fa fa-check-circle me-2"></i>{{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Alert Error saat Login GAGAL (Soal 2) --}}
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ url('/auth') }}" method="POST">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="text" name="email" class="form-control" id="email"
                                    placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                                <label for="email">Email</label>
                            </div>

                            <div class="form-floating mb-2">
                                <input type="password" name="password" class="form-control" id="password"
                                    placeholder="Password" required>
                                <label for="password">Password</label>
                            </div>

                            <div class="d-flex justify-content-end mb-4">
                                <a class="small text-primary" href="{{ route('password.request') }}">Lupa password?</a>
                            </div>

                            <button class="btn btn-primary w-100 py-3 mb-3 fw-bold" type="submit">Masuk</button>

                            <a href="{{ route('redirect.google') }}"
                                class="btn btn-light border text-dark w-100 py-3 mb-3 fw-bold shadow-sm btn-google-custom">
                                <i class="fab fa-google me-2"></i>Login dengan Google
                            </a>

                            <div class="text-center">
                                <p class="mb-0">Belum punya akun? <a class="text-primary fw-bold"
                                        href="{{ route('register') }}">Daftar di sini</a></p>
                                <a class="text-muted small mt-2 d-inline-block" href="{{ url('/') }}">← Kembali ke
                                    Beranda</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Login Form End -->
@endsection
<style>
    .btn-google-custom {
        transition: all 0.2s ease;
    }

    .btn-google-custom:hover {
        background-color: #fff8f0;
        border-color: #FEA116 !important;
        color: #181d38 !important;
        transform: translateY(-1px);
        box-shadow: 0 0.25rem 0.75rem rgba(254, 161, 22, 0.2) !important;
    }

    .btn-google-custom:active {
        background-color: #ffedd5;
        border-color: #e08e12 !important;
        transform: translateY(0);
    }
</style>