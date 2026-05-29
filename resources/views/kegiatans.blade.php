<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kegiatan</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f5f5f5;
        }

        nav{
            width:100%;
            background:#111;
            padding:25px 60px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            color:white;
            font-size:35px;
            font-weight:bold;
        }

        .menu{
            display:flex;
            gap:35px;
            align-items:center;
        }

        .menu a{
            color:white;
            text-decoration:none;
            font-size:22px;
            font-weight:bold;
        }

        .login{
            background:#ff4d4d;
            padding:18px 35px;
            border-radius:50px;
        }

        .hero{
            width:100%;
            height:420px;
            background:#777;
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            color:white;
        }

        .hero h1{
            font-size:75px;
            margin-bottom:20px;
        }

        .hero p{
            font-size:30px;
        }

        .container{
            width:90%;
            margin:auto;
            padding:70px 0;
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:40px;
        }

        .card{
            background:white;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }

        .card img{
            width:100%;
            height:320px;
            object-fit:cover;
        }

        .content{
            padding:25px;
        }

        .content h2{
            font-size:35px;
            margin-bottom:15px;
        }

        .content p{
            font-size:22px;
            line-height:1.6;
        }

    </style>

</head>
<body>

<nav>

    <div class="logo">
        MAWA RANE
    </div>

    <div class="menu">

        <a href="/">Beranda</a>
        <a href="/profil">Profil</a>
        <a href="/kegiatan">Kegiatan</a>
        <a href="/galeri">Galeri</a>
        <a href="/layanan">Layanan</a>

        <a href="/login" class="login">
            Login
        </a>

    </div>

</nav>

<div class="hero">

    <h1>Kegiatan Kami</h1>

    <p>
        Berbagai kegiatan seni dan budaya
    </p>

</div>

<div class="container">

    @foreach($kegiatans as $item)

    <div class="card">

        @php
            $imageSrc = \App\Support\ImagePath::url($item->gambar);
        @endphp

        <img src="{{ $imageSrc }}" loading="lazy" decoding="async" alt="{{ $item->judul }}">

        <div class="content">

            <h2>
                {{ $item->judul }}
            </h2>

            <p>
                {{ $item->deskripsi }}
            </p>

        </div>

    </div>

    @endforeach

</div>

</body>
</html>