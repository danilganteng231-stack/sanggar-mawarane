@extends('layouts.app')

@section('title', 'Galeri - Sanggar Mawa Rane')

@section('styles')
<style>
    .page-hero{
        min-height:clamp(270px, 33vw, 365px);
        padding:var(--nav-height) var(--page-inline) 20px;
        background:
            linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
            url('{{ \App\Support\ImagePath::url($setting->latar_galeri ?? null) }}');
        background-size:cover;
        background-position:center;
        display:flex;
        justify-content:center;
        align-items:center;
        text-align:center;
        color:white;
    }

    .page-hero h1{
        font-size:clamp(30px, 3.1vw, 43px);
        line-height:1.15;
        margin-bottom:8px;
        font-weight:700;
    }

    .page-hero p{
        font-size:clamp(15px, 1.55vw, 22px);
    }

    .gallery-section{
        background:#eef2f7;
        padding:clamp(30px, 4.2vw, 60px) var(--page-inline) clamp(48px, 7vw, 118px);
        min-height:516px;
    }

    .gallery-grid{
        display:grid;
        align-items:stretch;
        grid-auto-rows:1fr;
        grid-template-columns:repeat(auto-fit,minmax(min(100%, 295px),1fr));
        gap:clamp(18px, 2.5vw, 38px);
        max-width:1600px;
        margin:0 auto;
    }

    .gallery-item{
        display:flex;
        flex-direction:column;
        min-height:460px;
        height:100%;
        background:white;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 18px 32px rgba(15,23,42,0.08);
    }

    .gallery-item img{
        width:100%;
        aspect-ratio:16 / 10;
        height:auto;
        object-fit:cover;
        background:#dbe3ef;
    }

    .gallery-body{
        flex:1;
        display:flex;
        flex-direction:column;
        justify-content:space-between;
        gap:14px;
        min-height:220px;
        padding:clamp(18px, 2vw, 26px) clamp(18px, 2vw, 26px) clamp(20px, 2.3vw, 30px);
    }

    .gallery-footer{
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
        gap:12px;
        flex-wrap:wrap;
        margin-top:auto;
    }

    .gallery-item h3{
        color:#050505;
        font-size:clamp(20px, 1.95vw, 27px);
        line-height:1.35;
        font-weight:700;
        margin-bottom:14px;
        min-height:calc(1.35em * 4);
    }

    .gallery-body p.description{
        color:#586174;
        font-size:clamp(15px, 1.3vw, 18px);
        line-height:1.65;
        margin-bottom:18px;
        /* clamp description to fixed number of lines for consistent gallery item height */
        display:-webkit-box;
        -webkit-line-clamp:4;
        -webkit-box-orient:vertical;
        overflow:hidden;
        min-height:calc(1.65em * 4);
        max-height:calc(1.65em * 4);
        flex:1 1 auto;
    }

    .gallery-footer{
        display:flex;
        justify-content:space-between;
        align-items:flex-end;
        gap:12px;
        flex-wrap:wrap;
        margin-top:auto;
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

    .empty{
        grid-column:1/-1;
        text-align:center;
        font-size:18px;
        color:#6b7280;
        padding:50px 0;
    }

    @media(max-width:768px){
        .gallery-grid{
            grid-template-columns:1fr;
        }

        /* mobile: shorter preview */
        .gallery-body p.description{
            display:-webkit-box;
            -webkit-line-clamp:4;
            -webkit-box-orient:vertical;
            overflow:hidden;
            min-height:calc(1.65em * 4);
        }

        .gallery-footer .read-more{
            display:inline-block;
        }
    }
</style>
@endsection

@section('content')
<section class="page-hero">
    <div>
        <h1>Galeri</h1>
        <p>Koleksi foto kegiatan kami</p>
    </div>
</section>

<section class="gallery-section">
    <div class="gallery-grid">
        @forelse($galeris as $galeri)
            <article class="gallery-item">
                <img src="{{ \App\Support\ImagePath::url($galeri->gambar) }}" alt="{{ $galeri->judul }}">
                <div class="gallery-body">
                    <h3>{{ $galeri->judul }}</h3>
                    @if($galeri->deskripsi)
                        <p class="description">{{ \Illuminate\Support\Str::limit(strip_tags($galeri->deskripsi), 120, '...') }}</p>
                    @endif
                    <div class="gallery-footer">
                        <a class="read-more" href="{{ route('galeri.show', $galeri->id) }}">Baca selengkapnya</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty">Belum ada foto galeri...</div>
        @endforelse
    </div>
</section>
@endsection
