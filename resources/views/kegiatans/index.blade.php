@extends('layouts.app')

@section('title', 'Kegiatan - Sanggar Mawa Rane')

@section('styles')
<style>
    .page-hero{
        min-height:clamp(285px, 37vw, 420px);
        padding:var(--nav-height) var(--page-inline) 20px;
        background:
            linear-gradient(rgba(0,0,0,0.52), rgba(0,0,0,0.52)),
            url('{{ \App\Support\ImagePath::url($setting->latar_kegiatan ?? null) }}');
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
        margin-bottom:14px;
        font-weight:700;
    }

    .page-hero p{
        font-size:clamp(15px, 1.9vw, 27px);
    }

    .content-section{
        background:#f3f3f3;
        padding:clamp(32px, 5vw, 76px) var(--page-inline) clamp(44px, 6vw, 84px);
    }

    .card-grid{
        display:grid;
        align-items:stretch;
        grid-auto-rows:1fr;
        grid-template-columns:repeat(auto-fit,minmax(min(100%, 300px),1fr));
        gap:clamp(18px, 2.5vw, 38px);
        max-width:1390px;
        margin:0 auto;
    }

    .content-card{
        display:flex;
        flex-direction:column;
        min-height:460px;
        height:100%;
        background:white;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 18px 32px rgba(15,23,42,0.08);
    }

    .content-card img{
        width:100%;
        aspect-ratio:16 / 10;
        height:auto;
        object-fit:cover;
    }

    .card-body{
        flex:1;
        display:flex;
        flex-direction:column;
        justify-content:space-between;
        gap:14px;
        min-height:240px;
        padding:clamp(20px, 2.2vw, 34px) clamp(18px, 2vw, 28px);
    }

    .card-footer{
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
        gap:12px;
        flex-wrap:wrap;
        margin-top:auto;
    }

    .card-body h3{
        color:#050505;
        font-size:clamp(21px, 2.05vw, 30px);
        line-height:1.3;
        margin-bottom:20px;
        font-weight:700;
        min-height:calc(1.3em * 4);
    }

    .card-body p.description{
        color:#586174;
        font-size:clamp(15px, 1.45vw, 20px);
        line-height:1.55;
        margin-bottom:18px;
        /* clamp description to fixed number of lines for consistent card height */
        display:-webkit-box;
        -webkit-line-clamp:4;
        -webkit-box-orient:vertical;
        overflow:hidden;
        min-height:calc(1.55em * 4);
        max-height:calc(1.55em * 4);
        flex:1 1 auto;
    }

    .card-footer{
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
        gap:12px;
        flex-wrap:wrap;
        margin-top:auto;
    }

    .card-body small{
        color:#8a8f99;
        font-size:clamp(13px, 1.1vw, 16px);
    }

    .read-more{
        display:inline-block;
        color:#2563eb;
        font-weight:600;
        text-decoration:none;
        transition:color .2s ease;
    }

    .read-more:hover{
        color:#1d4ed8;
    }

    .empty-text{
        grid-column:1/-1;
        text-align:center;
        color:#64748b;
        font-size:20px;
    }

    @media(max-width:768px){
        .card-grid{
            grid-template-columns:1fr;
        }

        /* mobile: shorter preview */
        .card-body p.description{
            display:-webkit-box;
            -webkit-line-clamp:4;
            -webkit-box-orient:vertical;
            overflow:hidden;
            min-height:calc(1.55em * 4);
        }

        .read-more{
            display:inline-block;
        }
    }
</style>
@endsection

@section('content')
<section class="page-hero">
    <div>
        <h1>Kegiatan Kami</h1>
        <p>Berbagai kegiatan seni dan budaya</p>
    </div>
</section>

<section class="content-section">
    <div class="card-grid">
        @forelse($kegiatans as $kegiatan)
            <article class="content-card">
                <img src="{{ \App\Support\ImagePath::url($kegiatan->gambar) }}" alt="{{ $kegiatan->judul }}">

                <div class="card-body">
                    <h3>{{ $kegiatan->judul }}</h3>
                    <p class="description">{{ \Illuminate\Support\Str::limit(strip_tags($kegiatan->deskripsi), 120, '...') }}</p>
                    <div class="card-footer">
                        <small>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->translatedFormat('d M Y') }}</small>
                        <a class="read-more" href="{{ route('kegiatan.show', $kegiatan->id) }}">Baca selengkapnya</a>
                    </div>
                </div>
            </article>
        @empty
            <p class="empty-text">Belum ada kegiatan...</p>
        @endforelse
    </div>
</section>
@endsection
