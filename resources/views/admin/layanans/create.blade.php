@extends('admin.layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
<div class="admin-page">
    <div class="admin-form-header">
        <div>
            <h1 class="admin-page-title">Tambah Layanan</h1>
            <p class="admin-page-subtitle">Tambahkan layanan baru dengan tampilan yang rapi dan responsif untuk semua perangkat.</p>
        </div>
        <a href="{{ route('admin.layanans.index') }}" class="admin-action-btn back">Kembali</a>
    </div>

    <div class="admin-form-shell">
        <div class="admin-form-card">
            <div class="admin-form-card-intro">
                <h2>Form Tambah Layanan</h2>
                <p>Isi detail layanan dengan jelas agar tampilan admin dan publik tetap terjaga.</p>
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

            <form action="{{ route('admin.layanans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Judul</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required>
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
                    <a href="{{ route('admin.layanans.index') }}" class="btn back">Batal</a>
                    <button type="submit" class="btn save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
