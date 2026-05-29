@extends('layouts.app')

@section('title','Beranda')

@section('styles')
<style>
    .home-hero{
        width:100%;
        min-height:100svh;
        padding:var(--nav-height) var(--page-inline) clamp(40px, 7vw, 76px);
        background:
            linear-gradient(rgba(0,0,0,0.52),rgba(0,0,0,0.52)),
            url('{{ \App\Support\ImagePath::url($setting->latar_beranda ?? null) }}');
        background-size:cover;
        background-position:center;
        display:flex;
        justify-content:center;
        align-items:center;
        text-align:center;
        color:white;
    }

    .home-hero-content{
        max-width:920px;
        padding:clamp(20px, 3vw, 32px);
    }

    .home-hero h1{
        font-size:clamp(36px, 6vw, 72px);
        line-height:1.15;
        margin-bottom:25px;
        font-weight:700;
        letter-spacing:-0.04em;
    }

    .home-hero p{
        font-size:clamp(17px, 2.1vw, 26px);
        margin-bottom:clamp(28px, 4vw, 40px);
        font-weight:400;
    }

    .home-hero a{
        display:inline-block;
        background:#ff4d4f;
        color:white;
        text-decoration:none;
        padding:clamp(14px, 1.4vw, 20px) clamp(30px, 3.4vw, 50px);
        border-radius:50px;
        font-size:clamp(16px, 1.65vw, 23px);
        font-weight:600;
        transition:0.3s;
    }

    .home-hero a:hover{
        background:#ff3438;
        transform:translateY(-3px);
    }

    @media(max-width:768px){
        .home-hero{
            background-position:center center;
        }

        .home-hero h1{
            margin-bottom:14px;
        }

        .home-hero p{
            margin-bottom:28px;
        }
    }
</style>
@endsection

@section('content')
<section class="home-hero">
    <div class="home-hero-content">
        <h1>Sanggar Mawa Rane</h1>
        <p>Melestarikan Seni &amp; Budaya</p>
        <a href="{{ route('profil') }}">Lihat Profil</a>
    </div>
</section>
@endsection
