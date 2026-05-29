@extends('admin.layouts.app')

@section('title', 'Pengaturan Background')

@section('content')
<div class="admin-form-shell">
    <div class="admin-form-header">
        <div class="admin-form-title">
            <h2>Pengaturan Background</h2>
            <p>Kelola gambar latar untuk setiap halaman utama dari satu tempat.</p>
        </div>
    </div>

    <div class="admin-form-card">
        @if ($errors->any())
        <div class="error-list">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.setting.update') }}" enctype="multipart/form-data" class="admin-form">
            @csrf

            <div class="setting-grid">
                <div class="setting-card form-group">
                    <label for="latar_beranda">Background Beranda</label>
                    <input id="latar_beranda" type="file" name="latar_beranda" accept="image/*">
                    @if($setting->latar_beranda)
                    <div class="image-preview">
                        <span>Gambar saat ini</span>
                        <img src="{{ \App\Support\ImagePath::thumbUrl($setting->latar_beranda, 640) }}" alt="Background Beranda" loading="lazy" decoding="async">
                    </div>
                    @endif
                </div>

                <div class="setting-card form-group">
                    <label for="latar_kegiatan">Background Kegiatan</label>
                    <input id="latar_kegiatan" type="file" name="latar_kegiatan" accept="image/*">
                    @if($setting->latar_kegiatan)
                    <div class="image-preview">
                        <span>Gambar saat ini</span>
                        <img src="{{ \App\Support\ImagePath::thumbUrl($setting->latar_kegiatan, 640) }}" alt="Background Kegiatan" loading="lazy" decoding="async">
                    </div>
                    @endif
                </div>

                <div class="setting-card form-group">
                    <label for="latar_galeri">Background Galeri</label>
                    <input id="latar_galeri" type="file" name="latar_galeri" accept="image/*">
                    @if($setting->latar_galeri)
                    <div class="image-preview">
                        <span>Gambar saat ini</span>
                        <img src="{{ \App\Support\ImagePath::thumbUrl($setting->latar_galeri, 640) }}" alt="Background Galeri" loading="lazy" decoding="async">
                    </div>
                    @endif
                </div>

                <div class="setting-card form-group">
                    <label for="latar_layanan">Background Layanan</label>
                    <input id="latar_layanan" type="file" name="latar_layanan" accept="image/*">
                    @if($setting->latar_layanan)
                    <div class="image-preview">
                        <span>Gambar saat ini</span>
                        <img src="{{ \App\Support\ImagePath::thumbUrl($setting->latar_layanan, 640) }}" alt="Background Layanan" loading="lazy" decoding="async">
                    </div>
                    @endif
                </div>

                <div class="setting-card form-group">
                    <label for="latar_profil">Background Profil</label>
                    <input id="latar_profil" type="file" name="latar_profil" accept="image/*">
                    @if($setting->latar_profil)
                    <div class="image-preview">
                        <span>Gambar saat ini</span>
                        <img src="{{ \App\Support\ImagePath::thumbUrl($setting->latar_profil, 640) }}" alt="Background Profil" loading="lazy" decoding="async">
                    </div>
                    @endif
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection
