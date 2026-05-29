<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('css/web.css') }}">
    <style>
        body{display:flex;flex-direction:column;min-height:100svh;}
        .site-main{flex:1 1 auto;}
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            MAWA RANE
        </div>

        <ul class="nav-menu">
            <li><a href="/">Beranda</a></li>
            <li><a href="/profil">Profil</a></li>
            <li><a href="/kegiatans">Kegiatan</a></li>
            <li><a href="/galeris">Galeri</a></li>
            <li><a href="/layanans">Layanan</a></li>
        </ul>

        <a href="/login" class="login-btn">
            Login
        </a>

    </nav>

    <main class="site-main">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        © 2026 Sanggar Mawa Rane. All rights reserved.
    </footer>

</body>
</html>