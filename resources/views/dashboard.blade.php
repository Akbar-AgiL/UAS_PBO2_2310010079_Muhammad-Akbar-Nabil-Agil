@extends('layouts.app')

@section('content')

<!-- Header Selamat Datang -->
<div class="dashboard-card mb-4">
    <h1 class="dashboard-title">
        Selamat Datang, {{ Auth::user()->name }} 👋
    </h1>
    <p>Halaman Dashboard menampilkan statistik realtime Data Karyawan dan Data Sembako</p>

    <!-- Statistik -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h3>👨‍💼 Data Karyawan</h3>
                    <h2 class="fw-bold text-primary">
                        {{ $totalKaryawan }}
                    </h2>
                    <p class="mb-0">Total Karyawan</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-center shadow-sm border-0">
                <div class="card-body">
                    <h3>📦 Data Sembako</h3>
                    <h2 class="fw-bold text-success">
                        {{ $totalSembako }}
                    </h2>
                    <p class="mb-0">Total Sembako</p>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
