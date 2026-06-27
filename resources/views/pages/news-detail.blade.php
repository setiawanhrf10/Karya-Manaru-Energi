@extends('layouts.app')
@section('title', $article->title)
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('news') }}" class="btn btn-outline-secondary btn-sm mb-4">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <small class="text-muted d-block mb-2">
                <i class="bi bi-calendar3"></i> {{ $article->created_at->format('d M Y') }} &nbsp;
                <i class="bi bi-person"></i> {{ $article->author }}
            </small>
            <h1 class="fw-bold mb-4" style="color:#1a3c6e;">{{ $article->title }}</h1>
            <hr>

            @if($article->image)
                <img src="{{ asset('storage/' . $article->image) }}"
                     alt="{{ $article->title }}"
                     class="img-fluid rounded mb-4"
                     style="width: 100%; max-height: 400px; object-fit: cover;">
            @endif

            <p class="lead" style="line-height:1.9;">{{ $article->content }}</p>
        </div>
    </div>
</div>
@endsection
