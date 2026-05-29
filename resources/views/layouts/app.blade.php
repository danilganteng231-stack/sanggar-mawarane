<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        :root{
            --nav-height:88px;
            --page-inline:clamp(20px, 6vw, 84px);
        }

        body{
            background:#eef2f7;
            color:#111827;
            overflow-x:hidden;
            display:flex;
            flex-direction:column;
            min-height:100svh;
        }

        .site-main{
            flex:1 1 auto;
            display:block;
        }

        .navbar{
            width:100%;
            height:var(--nav-height);
            padding:0 var(--page-inline);
            background:rgba(5,5,5,0.86);
            display:flex;
            align-items:center;
            gap:42px;
            position:fixed;
            top:0;
            left:0;
            z-index:999;
            backdrop-filter:blur(10px);
        }

        .logo{
            color:white;
            font-size:clamp(22px, 2vw, 29px);
            font-weight:700;
            letter-spacing:-1px;
            margin-right:auto;
        }

        .nav-menu{
            display:flex;
            align-items:center;
            gap:clamp(18px, 2.25vw, 34px);
            list-style:none;
        }

        .mobile-login-item{
            display:none;
        }

        .nav-menu a{
            color:white;
            text-decoration:none;
            font-size:clamp(16px, 1.35vw, 20px);
            font-weight:600;
            transition:0.3s;
        }

        .nav-menu a:hover{
            color:#ff5757;
        }

        .login-btn{
            background:#ff4d4f;
            color:white;
            text-decoration:none;
            padding:14px clamp(22px, 2vw, 31px);
            border-radius:50px;
            font-size:clamp(16px, 1.35vw, 20px);
            font-weight:600;
            transition:0.3s;
        }

        .login-btn:hover{
            background:#ff3438;
            transform:translateY(-2px);
        }

        .menu-toggle{
            width:46px;
            height:46px;
            display:none;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            gap:6px;
            border:0;
            border-radius:8px;
            background:rgba(255,255,255,0.12);
            cursor:pointer;
        }

        .menu-toggle span{
            width:24px;
            height:3px;
            border-radius:999px;
            background:white;
            transition:0.3s;
        }

        .menu-toggle.active span:nth-child(1){
            transform:translateY(9px) rotate(45deg);
        }

        .menu-toggle.active span:nth-child(2){
            opacity:0;
        }

        .menu-toggle.active span:nth-child(3){
            transform:translateY(-9px) rotate(-45deg);
        }

        .menu-overlay{
            position:fixed;
            inset:0;
            display:none;
            background:rgba(0,0,0,0.45);
            z-index:998;
        }

        .menu-overlay.active{
            display:block;
        }

        body.menu-open{
            overflow:hidden;
        }

        footer{
            background:#303030;
            color:white;
            text-align:center;
            padding:clamp(18px, 2.1vw, 27px) 20px;
            margin-top:0;
            font-size:clamp(13px, 1.35vw, 20px);
            font-weight:600;
        }

        img{
            max-width:100%;
            display:block;
        }

        @media(max-width:991px){
            :root{
                --nav-height:68px;
            }

            .navbar{
                height:var(--nav-height);
                padding:0 20px;
                position:fixed;
                flex-direction:row;
                gap:0;
            }

            .nav-menu{
                position:fixed;
                top:0;
                right:0;
                width:min(84vw, 340px);
                height:100svh;
                padding:calc(var(--nav-height) + 30px) 24px 24px;
                background:#111111;
                box-shadow:-18px 0 35px rgba(0,0,0,0.28);
                transform:translateX(100%);
                transition:transform 0.3s ease;
                z-index:1001;
                flex-direction:column;
                align-items:flex-start;
                justify-content:flex-start;
                gap:10px;
            }

            .logo{
                font-size:clamp(19px, 5vw, 23px);
                position:relative;
                z-index:1002;
                margin-right:auto;
            }

            .nav-menu.active{
                transform:translateX(0);
            }

            .nav-menu li{
                width:100%;
            }

            .nav-menu a{
                display:block;
                width:100%;
                border-radius:10px;
                padding:13px 12px;
                font-size:17px;
            }

            .nav-menu a:hover{
                background:rgba(255,255,255,0.08);
            }

            .navbar > .login-btn{
                display:none;
            }

            .mobile-login-item{
                display:block;
                margin-top:10px;
            }

            .mobile-login-item .login-btn{
                display:inline-block;
                width:100%;
                text-align:center;
                padding:13px 22px;
                font-size:16px;
            }

            .menu-toggle{
                display:flex;
                position:relative;
                z-index:1002;
            }
        }

        @media(max-width:600px){
            .navbar{
                padding:0 15px;
            }

            .menu-toggle{
                height:42px;
                width:42px;
            }

            footer{
                line-height:1.6;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
<nav class="navbar">
    <div class="logo">
        MAWA RANE
    </div>

    <ul class="nav-menu" id="nav-menu">
        <li><a href="{{ route('home') }}">Beranda</a></li>
        <li><a href="{{ route('profil') }}">Profil</a></li>
        <li><a href="{{ route('kegiatan.index') }}">Kegiatan</a></li>
        <li><a href="{{ route('galeri.index') }}">Galeri</a></li>
        <li><a href="{{ route('layanan.index') }}">Layanan</a></li>
        <li class="mobile-login-item"><a href="{{ route('admin.login') }}" class="login-btn">Login</a></li>
    </ul>

    <a href="{{ route('admin.login') }}" class="login-btn">
        Login
    </a>

    <button class="menu-toggle" type="button" aria-label="Buka menu" aria-controls="nav-menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>
</nav>
<div class="menu-overlay"></div>

<main class="site-main">
    @yield('content')
</main>

<footer>
    &copy; 2026 Sanggar Mawa Rane. All rights reserved.
</footer>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.querySelector('.menu-toggle');
        const menu = document.querySelector('.nav-menu');
        const overlay = document.querySelector('.menu-overlay');
        const links = document.querySelectorAll('.nav-menu a');

        function setMenu(open) {
            toggle.classList.toggle('active', open);
            menu.classList.toggle('active', open);
            overlay.classList.toggle('active', open);
            document.body.classList.toggle('menu-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        }

        toggle.addEventListener('click', function () {
            setMenu(!menu.classList.contains('active'));
        });

        overlay.addEventListener('click', function () {
            setMenu(false);
        });

        links.forEach(function (link) {
            link.addEventListener('click', function () {
                setMenu(false);
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setMenu(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 991) {
                setMenu(false);
            }
        });
    });
</script>
</body>
</html>
