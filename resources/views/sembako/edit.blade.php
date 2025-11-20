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
                <i class="bi bi-pencil-square"></i> Edit Data Sembako
            </h4>
        </div>

        <div class="card-body">

            <form action="{{ route('sembako.update', $sembako->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" 
                               value="{{ $sembako->kode_barang }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" 
                               value="{{ $sembako->nama_barang }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" 
                               value="{{ $sembako->kategori }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control" 
                               value="{{ $sembako->satuan }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" 
                               value="{{ $sembako->harga }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" 
                               value="{{ $sembako->stok }}" required>
                    </div>

                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('sembako.index') }}" class="btn btn-secondary">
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
