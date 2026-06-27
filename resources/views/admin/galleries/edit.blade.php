@extends('admin.layouts.app')
@section('title', 'Edit Galeri')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Edit Galeri</h4>
    <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>
<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Judul</label>
                <input type="text" name="title" class="form-control" value="{{ $gallery->title }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi (opsional)</label>
                <textarea name="description" class="form-control" rows="3">{{ $gallery->description }}</textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Gambar</label><br>
                @if($gallery->image)
                    <img src="{{ asset('storage/'.$gallery->image) }}" width="100" class="rounded mb-2"><br>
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
