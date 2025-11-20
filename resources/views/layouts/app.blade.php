<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Sembako</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Keren (Poppins) --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <style>
        .navbar-brand {
            font-family: 'Poppins', sans-serif !important;
            font-size: 26px;
            font-weight: 700 !important;
            letter-spacing: 1px;
            color: #ffffff !important;
            text-shadow: 0 0 4px rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container d-flex justify-content-center">
            <a class="navbar-brand text-center">Toko Sembako Akbar Agil</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>
