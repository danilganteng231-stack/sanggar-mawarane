@extends('admin.layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')
<div class="admin-page">
    <div class="admin-form-header">
        <div>
            <h1 class="admin-page-title">Tambah Kegiatan</h1>
            <p class="admin-page-subtitle">Tambahkan kegiatan baru dengan tampilan yang rapi dan responsif.</p>
        </div>
        <a href="{{ route('admin.kegiatans.index') }}" class="admin-action-btn back">Kembali</a>
    </div>

    <div class="admin-form-shell">
        <div class="admin-form-card">
            <div class="admin-form-card-intro">
                <h2>Form Tambah Kegiatan</h2>
                <p>Isi detail kegiatan dengan jelas agar tampilan admin tetap bersih dan mudah dikelola.</p>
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

            <form action="{{ route('admin.kegiatans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Kegiatan</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Upload Gambar</label>
                    <input type="file" name="gambar" accept="image/*" required>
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
