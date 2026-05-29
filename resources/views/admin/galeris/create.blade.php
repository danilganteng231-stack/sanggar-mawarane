@extends('admin.layouts.app')

@section('title', 'Tambah Galeri')

@section('content')
<div class="admin-page">
    <div class="admin-form-header">
        <div>
            <h1 class="admin-page-title">Tambah Galeri</h1>
            <p class="admin-page-subtitle">Tambahkan galeri baru agar foto tampil rapi di halaman publik.</p>
        </div>
        <a href="{{ route('admin.galeris.index') }}" class="admin-action-btn back">Kembali</a>
    </div>

    <div class="admin-form-shell">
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

            <form action="{{ route('admin.galeris.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Judul Galeri</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Upload Gambar</label>
                    <input type="file" name="gambar" accept="image/*" required>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.galeris.index') }}" class="btn back">Batal</a>
                    <button type="submit" class="btn save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

