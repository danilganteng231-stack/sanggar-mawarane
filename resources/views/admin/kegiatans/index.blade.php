@extends('admin.layouts.app')

@section('title', 'Data Kegiatan')

@section('content')
<div class="admin-page">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Data Kegiatan</h1>
            <p class="admin-page-subtitle">Kelola jadwal dan aktivitas dengan tampilan yang tetap rapi pada desktop maupun perangkat mobile.</p>
        </div>

        <a href="{{ route('admin.kegiatans.create') }}" class="add-btn">+ Tambah Data</a>
    </div>

    <div class="cards">
        @forelse($kegiatans as $item)
            <div class="card">
                <img src="{{ \App\Support\ImagePath::thumbUrl($item->gambar, 480) }}" alt="{{ $item->judul }}" loading="lazy" decoding="async">
                <h2>{{ $item->judul }}</h2>
                <p>{{ $item->deskripsi }}</p>
                <div class="tag-pill">{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('l, d F Y') }}</div>
                <div class="card-footer">
                    <a href="{{ route('admin.kegiatans.edit', $item->id) }}" class="edit-btn">Edit</a>
                    <a href="{{ route('admin.kegiatans.delete', $item->id) }}" class="delete-btn">Hapus</a>
                </div>
            </div>
        @empty
            <div class="empty-card">Belum ada data kegiatan.</div>
        @endforelse
    </div>
</div>
@endsection
