@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="card shadow-lg p-4" style="width: 420px; border-radius: 15px;">        

        <h3 class="text-center mb-4 text-success">
            <i class="bi bi-person-plus-fill"></i><br>
            <b>Buat Akun Baru</b>
        </h3>

        {{-- Alert jika ada error validasi --}}
        @if($errors->any())
            <div class="alert alert-danger text-center">
                <b>Registrasi gagal!</b> Periksa input Anda.
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Masukkan nama lengkap"
                       required
                       value="{{ old('name') }}">

                @error('name')
                    <div class="invalid-feedback">Nama tidak valid.</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Masukkan email"
                       required
                       value="{{ old('email') }}">

                @error('email')
                    <div class="invalid-feedback">Email sudah digunakan atau tidak valid.</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Password</label>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password"
                       required>

                @error('password')
                    <div class="invalid-feedback">Minimal 6 karakter.</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Konfirmasi Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       required
                       placeholder="Ulangi password">
            </div>

            <button class="btn btn-success w-100 mt-2">
                <i class="bi bi-check-circle"></i> Daftar Sekarang
            </button>

            <p class="text-center mt-3">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-success fw-bold">Login</a>
            </p>

        </form>

    </div>

</div>

<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" />

@endsection
