@extends('layouts.app')

@section('title', 'Profil')

@section('styles')
<style>
    .page-hero{
        min-height:clamp(285px, 37vw, 425px);
        padding:var(--nav-height) var(--page-inline) 20px;
        background:
            linear-gradient(rgba(0,0,0,0.58),rgba(0,0,0,0.58)),
            url('{{ \App\Support\ImagePath::url($setting->latar_profil ?? null) }}');
        background-size:cover;
        background-position:center;
        display:flex;
        justify-content:center;
        align-items:center;
        color:white;
        text-align:center;
    }

    .page-hero h1{
        font-size:clamp(30px, 3.4vw, 46px);
        line-height:1.15;
        margin-bottom:8px;
    }

    .page-hero p{
        font-size:clamp(15px, 1.6vw, 21px);
    }

    .profile-section{
        background:#eef2f7;
        padding:clamp(30px, 5vw, 70px) var(--page-inline) clamp(40px, 6vw, 76px);
    }

    .profile-card{
        max-width:1280px;
        background:white;
        border-radius:22px;
        padding:clamp(22px, 3vw, 44px) clamp(20px, 2.7vw, 38px);
        margin:0 auto clamp(18px, 3vw, 38px);
        box-shadow:0 18px 35px rgba(15,23,42,0.05);
    }

    .profile-card h2{
        color:#020617;
        font-size:clamp(24px, 2.5vw, 34px);
        line-height:1.2;
        margin-bottom:clamp(14px, 2vw, 24px);
        font-weight:700;
    }

    .profile-card p,
    .profile-card li{
        color:#4b5563;
        font-size:clamp(15px, 1.6vw, 20px);
        line-height:1.7;
    }

    .profile-card p + p{
        margin-top:20px;
    }

    .profile-card ul{
        padding-left:26px;
    }

    .profile-card li{
        margin-bottom:18px;
    }

    @media(max-width:768px){
        .page-hero{
            background-position:center;
        }

        .profile-card ul{
            padding-left:20px;
        }
    }
</style>
@endsection

@section('content')
<section class="page-hero">
    <div>
        <h1>Profil Sanggar</h1>
        <p>Melestarikan seni dan budaya Indonesia</p>
    </div>
</section>

<section class="profile-section">
    <div class="profile-card">
        <h2>Tentang Kami</h2>
        <p>
            Sanggar Mawa Rane merupakan sanggar budaya yang bergerak dalam pelestarian seni,
            budaya, dan tenun ikat tradisional sebagai warisan budaya daerah yang memiliki nilai
            sejarah dan identitas masyarakat. Sanggar ini menjadi tempat berkumpulnya para penenun,
            generasi muda, dan masyarakat untuk belajar, berkarya, serta menjaga kelestarian budaya
            lokal agar tetap dikenal dan diwariskan kepada generasi berikutnya.
        </p>
        <p>
            Selain menjadi pusat kegiatan menenun, Sanggar Mawa Rane juga aktif melaksanakan
            berbagai kegiatan budaya seperti pelatihan tenun ikat, pelatihan tarian tradisional
            Egong, diskusi budaya, hingga kegiatan pemberdayaan masyarakat. Dengan semangat
            kebersamaan dan gotong royong, sanggar ini terus berupaya mendukung pengembangan
            kreativitas masyarakat sekaligus memperkenalkan budaya lokal kepada masyarakat luas
            melalui berbagai kegiatan sosial dan budaya.
        </p>
    </div>

    <div class="profile-card">
        <h2>Visi</h2>
        <p>
            Menjadi sanggar seni dan budaya yang unggul, kreatif, dan berdaya saing dalam
            melestarikan, mengembangkan, serta memperkenalkan warisan seni dan budaya tradisional
            Indonesia kepada generasi muda dan masyarakat luas.
        </p>
    </div>

    <div class="profile-card">
        <h2>Misi</h2>
        <ul>
            <li>Menyelenggarakan pelatihan dan pembinaan seni tradisional secara berkelanjutan.</li>
            <li>Menjadi wadah kreativitas bagi para pelaku seni budaya.</li>
            <li>Melestarikan budaya lokal melalui kegiatan edukasi dan pertunjukan.</li>
            <li>Memanfaatkan teknologi digital untuk promosi budaya.</li>
            <li>Membangun kerja sama dengan berbagai pihak dalam pelestarian budaya.</li>
        </ul>
    </div>
</section>
@endsection
