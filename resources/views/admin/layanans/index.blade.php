@extends('admin.layouts.app')

@section('title', 'Data Layanan')

@section('content')
<div class="admin-page">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">Data Layanan</h1>
            <p class="admin-page-subtitle">Kelola layanan yang tampil di halaman publik dengan tampilan responsif di semua perangkat.</p>
        </div>

        <a href="{{ route('admin.layanans.create') }}" class="add-btn">+ Tambah Data</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="cards">
        @forelse($layanans as $layanan)
            <div class="card">
                <img src="{{ \App\Support\ImagePath::url($layanan->gambar) }}" alt="{{ $layanan->judul }}">

                <h2>{{ $layanan->judul }}</h2>
                <p>{{ $layanan->deskripsi }}</p>

                <div class="card-footer">
                    <a href="{{ route('admin.layanans.edit', $layanan->id) }}" class="edit-btn">Edit</a>
                    <a href="{{ route('admin.layanans.delete', $layanan->id) }}" class="delete-btn">Hapus</a>
                </div>
            </div>
        @empty
            <div class="empty-card">Belum ada layanan.</div>
        @endforelse
    </div>
</div>
@endsection
