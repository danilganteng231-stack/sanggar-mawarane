@extends('layouts.app')

@section('title','Layanan')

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

.cards{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(320px,1fr));

    gap:30px;

}

.card{

    background:white;

    border-radius:24px;

    overflow:hidden;

}

.card img{

    width:100%;
    height:250px;

    object-fit:cover;

}

.content{

    padding:25px;

}

.content h2{

    font-size:32px;
    margin-bottom:15px;

}

.content p{

    font-size:18px;
    line-height:1.7;

}

</style>

<div class="container">

    <div class="cards">

        @foreach($layanans as $item)

            <div class="card">

                @php
                    $imageSrc = \App\Support\ImagePath::url($item['gambar']);
                @endphp

                <img src="{{ $imageSrc }}" loading="lazy" decoding="async" alt="{{ $item['judul'] }}">

                <div class="content">

                    <h2>

                        {{ $item['judul'] }}

                    </h2>

                    <p>

                        {{ $item['deskripsi'] }}

                    </p>

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection