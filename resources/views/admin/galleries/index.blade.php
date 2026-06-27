@extends('admin.layouts.app')
@section('title', 'Kelola Galeri')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Kelola Galeri</h4>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Galeri
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3">
    @forelse($galleries as $gallery)
    <div class="col-md-3">
        <div class="card h-100">
            @if($gallery->image)
                <img src="{{ asset('storage/'.$gallery->image) }}" class="card-img-top object-fit-cover" style="height:180px;">
            @else
                <div class="bg-secondary d-flex align-items-center justify-content-center" style="height:180px;">
                    <i class="bi bi-image text-white fs-1"></i>
                </div>
            @endif
            <div class="card-body">
                <h6 class="fw-bold">{{ $gallery->title }}</h6>
                <p class="text-muted small">{{ Str::limit($gallery->description, 50) }}</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST"
                        onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center text-muted py-5">Belum ada galeri.</div>
        </div>
    </div>
    @endforelse
</div>
@endsection
