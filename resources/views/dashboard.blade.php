@extends('layouts.app')

@section('content')
<style>
    .dashboard-card {
        border-radius: 15px;
        background: linear-gradient(135deg, #1f1c2c, #928dab);
        color: white;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .dashboard-title {
        font-size: 35px;
        font-weight: bold;
    }
    .menu-card {
        border-radius: 15px;
        transition: 0.3s;
    }
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
</style>

<div class="dashboard-card mb-4">
    <h1 class="dashboard-title">Selamat Datang, {{ Auth::user()->name }} 👋</h1>
    <p>Ini adalah halaman dashboard aplikasi Sembako Anda.</p>
</div>

<div class="row">

    <div class="col-md-4 mb-3">
        <a href="/sembako" style="text-decoration:none;">
            <div class="card menu-card p-4 text-center">
                <h3>📦 Data Sembako</h3>
                <p>Kelola data barang sembako</p>
            </div>
        </a>
    </div>

    <div class="col-md-4 mb-3">
        <a href="/sembako/create" style="text-decoration:none;">
            <div class="card menu-card p-4 text-center">
                <h3>➕ Tambah Barang</h3>
                <p>Masukkan data sembako baru</p>
            </div>
        </a>
    </div>

    <div class="col-md-4 mb-3">
        <a href="/logout" style="text-decoration:none;">
            <div class="card menu-card p-4 text-center bg-danger text-white">
                <h3>🚪 Logout</h3>
                <p>Keluar dari aplikasi</p>
            </div>
        </a>
    </div>

</div>
@endsection