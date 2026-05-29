@extends('admin.layouts.app')

@section('title', 'Edit Kegiatan')

@section('content')
<div class="admin-page">
    <div class="admin-form-header">
        <div>
            <h1 class="admin-page-title">Edit Kegiatan</h1>
            <p class="admin-page-subtitle">Perbarui kegiatan agar tampil lebih rapi di semua ukuran layar.</p>
        </div>
        <a href="{{ route('admin.kegiatans.index') }}" class="admin-action-btn back">Kembali</a>
    </div>

    <div class="admin-form-shell">
        <div class="admin-form-card">
            <div class="admin-form-card-intro">
                <h2>Ubah Detail Kegiatan</h2>
                <p>Perbarui informasi kegiatan agar tetap rapi dan konsisten di seluruh tampilan admin.</p>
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

            <form action="{{ route('admin.kegiatans.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="judul" value="{{ old('judul', $kegiatan->judul) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', $kegiatan->tanggal) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Unggah Gambar Baru</label>
                    <input type="file" name="gambar" accept="image/*">
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.kegiatans.index') }}" class="btn back">Batal</a>
                    <button type="submit" class="btn save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
