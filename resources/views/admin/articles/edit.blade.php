@extends('admin.layouts.app')
@section('title', 'Edit Artikel')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Edit Artikel</h4>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>
<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Artikel</label>
                <input type="text" name="title" class="form-control" value="{{ $article->title }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Author</label>
                <input type="text" name="author" class="form-control" value="{{ $article->author }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Konten</label>
                <textarea name="content" class="form-control" rows="6" required>{{ $article->content }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Gambar</label><br>
                @if($article->image)
                    <img src="{{ asset('storage/'.$article->image) }}" width="100" class="rounded mb-2"><br>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
            </div>
            <button type="submit" class="btn btn-warning px-4">
                <i class="bi bi-save me-1"></i> Update
            </button>
        </form>
    </div>
</div>
@endsection
