{{-- resources/views/berita/show.blade.php --}}
@extends('layouts.app') {{-- Pastikan file layouts/app.blade.php ADA dan benar --}}

@section('title', $berita->judul)

@section('content')
<div class="container py-5">
    <h2 class="mb-4">{{ $berita->judul }}</h2>

    @if($berita->thumbnail)
        <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="Thumbnail" class="img-fluid mb-4">
    @endif

    <p class="text-muted">Dipublikasikan pada {{ $berita->created_at->translatedFormat('d M Y') }}</p>

    <div class="content">
        {!! $berita->konten !!}
    </div>

    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-4">← Kembali</a>
</div>
@endsection
