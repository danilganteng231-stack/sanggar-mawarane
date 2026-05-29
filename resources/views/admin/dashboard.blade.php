@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="dashboard-header">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Selamat datang di halaman admin Sanggar Mawa Rane.</p>
    </div>
</div>

<div class="dashboard-grid">
    <div class="stat-card">
        <span class="stat-label">Total Kegiatan</span>
        <strong>{{ $totalKegiatan }}</strong>
        <p>Data kegiatan yang tampil di halaman web.</p>
        <a href="{{ route('admin.kegiatans.index') }}">Kelola Kegiatan</a>
    </div>

    <div class="stat-card">
        <span class="stat-label">Total Galeri</span>
        <strong>{{ $totalGaleri }}</strong>
        <p>Foto galeri yang tersimpan di database.</p>
        <a href="{{ route('admin.galeris.index') }}">Kelola Galeri</a>
    </div>

    <div class="stat-card">
        <span class="stat-label">Total Layanan</span>
        <strong>{{ $totalLayanan }}</strong>
        <p>Layanan aktif yang tampil di halaman web.</p>
        <a href="{{ route('admin.layanans.index') }}">Kelola Layanan</a>
    </div>

    <div class="stat-card accent">
        <span class="stat-label">Background Aktif</span>
        <strong>{{ $totalBackground }}/5</strong>
        <p>Background yang sudah diganti dari gambar default.</p>
        <a href="{{ route('admin.setting.index') }}">Atur Background</a>
    </div>
</div>
@endsection
