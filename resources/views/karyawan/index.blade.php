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
                <i class="bi bi-people-fill"></i> Data Karyawan
            </h4>

            <a href="{{ route('karyawan.create') }}" class="btn btn-light text-primary fw-bold">
                <i class="bi bi-plus-circle"></i> Tambah Karyawan
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-hover table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Alamat</th>
                        <th width="160px"></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($karyawans as $karyawan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $karyawan->nama }}</td>
                        <td>{{ $karyawan->jabatan }}</td>
                        <td>{{ $karyawan->alamat }}</td>

                        <td>
                            <!-- Tombol Edit -->
                            <a href="{{ route('karyawan.edit', $karyawan->id) }}"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('karyawan.destroy', $karyawan->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin pecat karyawan ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash-fill"></i> Pecat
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
