@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Tombol kembali ke Dashboard -->
    <a href="{{ route('dashboard') }}" class="btn btn-dark mb-3">
        <i class="bi bi-house-door-fill"></i> Dashboard
    </a>

    <!-- Card Form -->
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0">
                <i class="bi bi-person-plus-fill"></i> Tambah Data Karyawan
            </h4>
        </div>

        <div class="card-body">

            <form action="{{ route('karyawan.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Karyawan</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               placeholder="Masukkan nama karyawan"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="text"
                               name="jabatan"
                               class="form-control"
                               placeholder="Contoh: Admin, Kasir"
                               required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Alamat lengkap karyawan"
                                  required></textarea>
                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali ke Data
                    </a>

                    <button class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Simpan Data
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- CDN Ikon Bootstrap -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
@endsection
