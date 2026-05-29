@extends('admin.layouts.app')

@section('title', 'Edit Galeri')

@section('content')
<div class="admin-page">
    <div class="admin-form-header">
        <div>
            <h1 class="admin-page-title">Edit Galeri</h1>
            <p class="admin-page-subtitle">Perbarui data galeri agar tampil rapi dan fleksibel di semua perangkat.</p>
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

            <form action="{{ route('admin.galeris.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Judul Foto</label>
                    <input type="text" name="judul" value="{{ old('judul', $galeri->judul) }}" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Unggah Gambar Baru</label>
                    <input type="file" name="gambar" accept="image/*">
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
