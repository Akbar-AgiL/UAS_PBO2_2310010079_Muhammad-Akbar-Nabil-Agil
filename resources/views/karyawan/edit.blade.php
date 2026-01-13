@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Tombol kembali ke Dashboard -->
    <a href="{{ route('dashboard') }}" class="btn btn-dark mb-3">
        <i class="bi bi-house-door-fill"></i> Dashboard
    </a>

    <!-- Card Form -->
    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark py-3">
            <h4 class="mb-0">
                <i class="bi bi-pencil-square"></i> Edit Data Karyawan
            </h4>
        </div>

        <div class="card-body">

            <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Karyawan</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ $karyawan->nama }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="text"
                               name="jabatan"
                               class="form-control"
                               value="{{ $karyawan->jabatan }}"
                               required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3"
                                  required>{{ $karyawan->alamat }}</textarea>
                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>

                    <button class="btn btn-warning">
                        <i class="bi bi-check2-circle"></i> Update Data
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
@endsection
