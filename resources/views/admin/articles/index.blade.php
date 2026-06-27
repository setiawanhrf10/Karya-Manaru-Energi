@extends('admin.layouts.app')
@section('title', 'Kelola Artikel')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Kelola Artikel</h4>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Artikel
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Author</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($article->image)
                            <img src="{{ asset('storage/'.$article->image) }}" width="60" height="60" class="rounded object-fit-cover">
                        @else
                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                                <i class="bi bi-image text-white"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ Str::limit($article->title, 40) }}</td>
                    <td>{{ $article->author }}</td>
                    <td>{{ $article->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin hapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $articles->links() }}</div>
    </div>
</div>
@endsection
