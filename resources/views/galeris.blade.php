@extends('layouts.app')

@section('title','Galeri')

@section('content')

<style>

body{
    background:#edf1f5;
}

.container{

    width:90%;
    margin:auto;

    padding:140px 0 60px;

}

.gallery{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(320px,1fr));

    gap:30px;

}

.item{

    background:white;

    border-radius:24px;

    overflow:hidden;

}

.item img{

    width:100%;
    height:260px;

    object-fit:cover;

}

.title{

    padding:20px;
    font-size:28px;
    font-weight:bold;

}

</style>

<div class="container">

    <div class="gallery">

        @foreach($galeris as $item)

            <div class="item">

                @php
                    $imageSrc = \App\Support\ImagePath::url($item['gambar']);
                @endphp

                <img src="{{ $imageSrc }}" loading="lazy" decoding="async" alt="{{ $item['judul'] }}">

                <div class="title">

                    {{ $item['judul'] }}

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection