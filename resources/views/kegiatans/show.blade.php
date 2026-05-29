@extends('layouts.app')

@section('title', $kegiatan->judul . ' - Kegiatan')

@section('styles')
<style>
    .page-hero{
        min-height:clamp(285px, 37vw, 420px);
        padding:var(--nav-height) var(--page-inline) clamp(24px, 4vw, 48px);
        background:
            linear-gradient(rgba(0,0,0,0.52), rgba(0,0,0,0.52)),
            url('{{ \App\Support\ImagePath::url($setting->latar_kegiatan ?? null) }}');
        background-size:cover;
        background-position:center;
        display:flex;
        justify-content:center;
        align-items:flex-end;
        text-align:center;
        color:white;
    }

    .page-hero h1{
        font-size:clamp(30px, 4vw, 58px);
        line-height:1.15;
        margin-bottom:14px;
        font-weight:700;
    }

    .page-hero p{
        font-size:clamp(15px, 1.9vw, 27px);
    }

    .detail-section{
        background:#f9fafb;
        padding:clamp(36px, 5vw, 88px) var(--page-inline) clamp(44px, 6vw, 90px);
        max-width:1200px;
        margin:0 auto;
    }

    .detail-card{
        background:white;
        border-radius:24px;
        overflow:hidden;
        box-shadow:0 22px 48px rgba(15,23,42,0.08);
    }

    .detail-card img{
        width:100%;
        aspect-ratio:16 / 8;
        object-fit:cover;
    }

    .detail-body{
        padding:clamp(32px, 2.5vw, 42px);
    }

    .detail-body h2{
        margin-bottom:18px;
        font-size:clamp(28px, 2.75vw, 46px);
        line-height:1.1;
        color:#101828;
    }

    .detail-meta{
        display:flex;
        gap:14px;
        flex-wrap:wrap;
        align-items:center;
        margin-bottom:32px;
        color:#6b7280;
        font-size:clamp(14px, 1.1vw, 16px);
    }

    .detail-body p{
        color:#475569;
        font-size:clamp(16px, 1.4vw, 20px);
        line-height:1.9;
        margin-bottom:32px;
        white-space:pre-line;
    }

    .back-link{
        display:inline-block;
        padding:12px 22px;
        border-radius:999px;
        background:#1d4ed8;
        color:white;
        text-decoration:none;
        font-weight:600;
        transition:transform .2s ease, background .2s ease;
    }

    .back-link:hover{
        transform:translateY(-1px);
        background:#2563eb;
    }
</style>
@endsection

@section('content')
<section class="page-hero">
    <div>
        <h1>Detail Kegiatan</h1>
        <p>Informasi lengkap kegiatan tanpa pengulangan judul</p>
    </div>
</section>

<section class="detail-section">
    <article class="detail-card">
        <img src="{{ \App\Support\ImagePath::url($kegiatan->gambar) }}" alt="{{ $kegiatan->judul }}">

        <div class="detail-body">
            <h2>{{ $kegiatan->judul }}</h2>
            <div class="detail-meta">
                <span>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->translatedFormat('d M Y') }}</span>
            </div>
            <p>{!! nl2br(e($kegiatan->deskripsi)) !!}</p>
            <a class="back-link" href="{{ route('kegiatan.index') }}">Kembali ke daftar kegiatan</a>
        </div>
    </article>
</section>
@endsection
