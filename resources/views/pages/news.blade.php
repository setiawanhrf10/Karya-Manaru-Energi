@extends('layouts.app')
@section('title', 'Berita - PT. Karya Manaru Energi')
@section('content')

<div class="bg-light py-4 border-bottom mb-4">
    <div class="container">
        <h2 class="section-title mb-0">Berita & Artikel</h2>
    </div>
</div>

<div class="container py-4">
    <div class="row">
        @foreach($articles as $article)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <small class="text-muted"><i class="bi bi-calendar3"></i> {{ $article->created_at->format('d M Y') }} · <i class="bi bi-person"></i> {{ $article->author }}</small>
                    <h5 class="card-title fw-bold mt-2">{{ $article->title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($article->content, 120) }}</p>
                    <a href="{{ route('news.detail', $article->id) }}" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
