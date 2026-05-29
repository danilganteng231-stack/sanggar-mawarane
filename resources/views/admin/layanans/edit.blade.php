@extends('admin.layouts.app')

@section('title', 'Edit Layanan')

@section('content')
<div class="admin-page">
    <div class="admin-form-header">
        <div>
            <h1 class="admin-page-title">Edit Layanan</h1>
            <p class="admin-page-subtitle">Perbarui layanan dengan tampilan yang lebih rapi dan responsif di semua perangkat.</p>
        </div>
        <a href="{{ route('admin.layanans.index') }}" class="admin-action-btn back">Kembali</a>
    </div>

    <div class="admin-form-shell">
        <div class="admin-form-card">
            <div class="admin-form-card-intro">
                <h2>Ubah Detail Layanan</h2>
                <p>Perbarui tampilan layanan agar tetap bersih dan mudah dikelola dari admin.</p>
            </div>

            @if ($errors->any())
                <div class="error-list">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.layanans.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Judul</label>
                    <input type="text" name="judul" value="{{ old('judul', $layanan->judul) }}" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Upload Gambar Baru</label>
                    <input type="file" name="gambar" accept="image/*">
                    @if($layanan->gambar)
                        <div class="image-preview">
                            <img src="{{ \App\Support\ImagePath::url($layanan->gambar) }}" alt="{{ $layanan->judul }}">
                        </div>
                    @endif
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.layanans.index') }}" class="btn back">Batal</a>
                    <button type="submit" class="btn save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
