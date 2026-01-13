<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sembako App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<style>
    body {
        background-color: #f4f6f9;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 240px;
        height: 100vh;
        background: linear-gradient(180deg, #1f1c2c, #928dab);
        color: white;
        padding-top: 30px;
    }

    .sidebar a {
        display: block;
        padding: 15px 25px;
        color: white;
        text-decoration: none;
        font-weight: 500;
    }

    .sidebar a:hover {
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
    }

    .content {
        margin-left: 260px;
        padding: 20px;
    }
</style>

@auth
<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center mb-4">🛒 Sembako App</h4>

    <a href="/dashboard">🏠 Dashboard</a>
    <a href="/karyawan">👨‍💼 Data Karyawan</a>
    <a href="/sembako">📦 Data Sembako</a>
    

    <form action="/logout" method="POST" class="mt-3 px-3">
        @csrf
        <button type="submit" class="btn btn-danger w-100">🚪 Logout</button>
    </form>
</div>
@endauth

<!-- Content -->
<div class="{{ Auth::check() ? 'content' : '' }}">
    @yield('content')
</div>

</body>
</html>
