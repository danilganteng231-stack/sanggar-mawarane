@extends('admin.layouts.app')

@section('title', 'Data Galeri')

@section('content')
<div class="admin-page">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Data Galeri</h1>
            <p class="admin-page-subtitle">Kelola foto galeri yang tampil di halaman publik dengan layout responsif untuk semua perangkat.</p>
        </div>

        <a href="{{ route('admin.galeris.create') }}" class="add-btn">+ Tambah Data</a>
    </div>

    <div class="cards">
        @forelse($galeris as $galeri)
            <div class="card">
                <img src="{{ \App\Support\ImagePath::thumbUrl($galeri->gambar, 480) }}" alt="{{ $galeri->judul }}" loading="lazy" decoding="async">
                <h2>{{ $galeri->judul }}</h2>
                <p>{{ $galeri->deskripsi }}</p>
                <div class="card-footer">
                    <a href="{{ route('admin.galeris.edit', $galeri->id) }}" class="edit-btn">Edit</a>
                    <a href="{{ route('admin.galeris.delete', $galeri->id) }}" class="delete-btn">Hapus</a>
                </div>
            </div>
        @empty
            <div class="empty-card">Belum ada data galeri.</div>
        @endforelse
    </div>
</div>
@endsection
