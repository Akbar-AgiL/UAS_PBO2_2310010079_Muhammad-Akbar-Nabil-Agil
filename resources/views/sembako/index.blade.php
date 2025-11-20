@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <!-- Tombol kembali ke dashboard -->
    <a href="{{ route('dashboard') }}" class="btn btn-dark mb-3">
        <i class="bi bi-house-door-fill"></i> Dashboard
    </a>

    <!-- Card utama -->
    <div class="card shadow-lg border-0">
        
        <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-box-seam-fill"></i> Data Sembako
            </h4>

            <a href="{{ route('sembako.create') }}" class="btn btn-light text-primary fw-bold">
                <i class="bi bi-plus-circle"></i> Tambah Sembako
            </a>
        </div>

        <div class="card-body">

            <table class="table table-hover table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="160px"></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $s)
                    <tr>
                        <!-- Nomor urut otomatis -->
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $s->kode_barang }}</td>
                        <td>{{ $s->nama_barang }}</td>
                        <td>{{ $s->kategori }}</td>
                        <td>{{ $s->satuan }}</td>
                        <td>Rp {{ number_format($s->harga) }}</td>
                        <td>{{ $s->stok }}</td>

                        <td>

                            <!-- Tombol Edit -->
                            <a href="{{ route('sembako.edit', $s->id) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('sembako.destroy', $s->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </button>

                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css">
@endsection
