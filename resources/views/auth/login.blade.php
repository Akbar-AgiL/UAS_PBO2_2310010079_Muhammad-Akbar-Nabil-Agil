@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="card shadow-lg p-4" style="width: 400px; border-radius: 15px;">

        <h3 class="text-center mb-4 text-primary">
            <i class="bi bi-person-circle"></i><br>
            <b>Login Akun</b>
        </h3>

        {{-- Pesan error umum jika login gagal --}}
        @if(session('error'))
            <div class="alert alert-danger text-center mb-3">
                {{ session('error') }}
            </div>
        @endif

        {{-- Pesan error validasi --}}
        @if($errors->any())
            <div class="alert alert-danger text-center mb-3">
                Email atau password salah!
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" 
                       name="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       required 
                       placeholder="Masukkan email"
                       value="{{ old('email') }}">

                @error('email')
                    <div class="invalid-feedback">
                        Email tidak ditemukan atau salah.
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Password</label>
                <input type="password" 
                       name="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       required 
                       placeholder="Masukkan password">

                @error('password')
                    <div class="invalid-feedback">
                        Password salah.
                    </div>
                @enderror
            </div>

            <button class="btn btn-primary w-100 mt-2">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>

            <p class="text-center mt-3">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-primary fw-bold">Register</a>
            </p>

        </form>

    </div>
</div>

<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" />

@endsection
