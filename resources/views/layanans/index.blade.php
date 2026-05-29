@extends('layouts.app')

@section('title', 'Layanan - Sanggar Mawa Rane')

@section('styles')
<style>
    .page-hero{
        min-height:clamp(270px, 34vw, 375px);
        padding:var(--nav-height) var(--page-inline) 20px;
        background:
            linear-gradient(rgba(0,0,0,0.54), rgba(0,0,0,0.54)),
            url('{{ \App\Support\ImagePath::url($setting->latar_layanan ?? null) }}');
        background-size:cover;
        background-position:center;
        display:flex;
        justify-content:center;
        align-items:center;
        text-align:center;
        color:white;
    }

    .page-hero h1{
        font-size:clamp(30px, 4vw, 58px);
        line-height:1.15;
        margin-bottom:clamp(9px, 1.35vw, 20px);
        font-weight:700;
    }

    .page-hero p{
        font-size:clamp(15px, 1.7vw, 24px);
    }

    .service-section{
        background:#eef2f7;
        padding:clamp(30px, 4vw, 50px) var(--page-inline) clamp(48px, 7vw, 110px);
        min-height:516px;
    }

    .service-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(min(100%, 330px),508px));
        justify-content:center;
        align-items:stretch;
        gap:clamp(18px, 2.5vw, 38px);
        max-width:1220px;
        margin:0 auto;
    }

    .service-card{
        background:white;
        border-radius:16px;
        overflow:hidden;
        box-shadow:0 18px 34px rgba(15,23,42,0.1);
        display:flex;
        flex-direction:column;
        height:100%;
    }

    .service-card img{
        width:100%;
        aspect-ratio:16 / 9;
        height:auto;
        object-fit:cover;
        background:#dbe3ef;
    }

    .service-body{
        padding:clamp(20px, 2.4vw, 35px) clamp(18px, 2vw, 25px) clamp(20px, 2vw, 29px);
        display:grid;
        flex:1;
        grid-template-rows:auto 1fr auto auto;
    }

    .service-body h3{
        color:#050505;
        font-size:clamp(20px, 1.9vw, 27px);
        line-height:1.3;
        margin-bottom:18px;
        font-weight:700;
    }

    .service-body p{
        color:#586174;
        font-size:clamp(15px, 1.42vw, 20px);
        line-height:1.55;
        margin-bottom:24px;
    }

    .btn-email{
        width:100%;
        min-height:clamp(48px, 4.3vw, 61px);
        display:flex;
        justify-content:center;
        align-items:center;
        background:#334155;
        color:white;
        text-decoration:none;
        border-radius:9px;
        font-size:clamp(15px, 1.55vw, 22px);
        font-weight:500;
        transition:0.3s;
    }

    .btn-email:hover{
        background:#1e293b;
    }

    .empty{
        grid-column:1/-1;
        text-align:center;
        color:#6b7280;
        font-size:18px;
        padding:60px 0;
    }

    @media(max-width:900px){
        .service-grid{
            grid-template-columns:1fr;
        }
    }

    @media(max-width:700px){
        .service-grid{
            grid-template-columns:1fr;
        }
    }
</style>
@endsection

@section('content')
<section class="page-hero">
    <div>
        <h1>Layanan</h1>
        <p>Layanan yang kami sediakan</p>
    </div>
</section>

<section class="service-section">
    <div class="service-grid">
        @forelse($layanans as $layanan)
            <article class="service-card">
                <img src="{{ \App\Support\ImagePath::url($layanan->gambar) }}" alt="{{ $layanan->judul }}">

                <div class="service-body">
                    <h3>{{ $layanan->judul }}</h3>
                    <p>{{ $layanan->deskripsi }}</p>

                    <a
                        href="mailto:mawarane83@gmail.com?subject=Minat Layanan {{ $layanan->judul }}"
                        class="btn-email"
                    >
                        Hubungi via Email
                    </a>
                </div>
            </article>
        @empty
            <div class="empty">Belum ada layanan...</div>
        @endforelse
    </div>
</section>
@endsection
