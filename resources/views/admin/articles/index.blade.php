@extends('layouts.admin')
@section('page-title', 'Artikel Analisis')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">Artikel Analisis</h5>
        <p class="text-muted small mb-0">Kelola artikel analisis internal rantai pasokan.</p>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-warning">
        <i class="bi bi-plus-lg me-1"></i> Tulis Artikel
    </a>
</div>

<form class="mb-4 row g-2 align-items-center" method="GET" action="{{ route('admin.articles.index') }}">
    <div class="col-sm-5">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="search" class="form-control border-start-0"
                   placeholder="Judul atau kategori…" value="{{ $search ?? '' }}">
        </div>
    </div>
    <div class="col-sm-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="Published" {{ request('status') === 'Published' ? 'selected' : '' }}>Published</option>
            <option value="Draft"     {{ request('status') === 'Draft'     ? 'selected' : '' }}>Draft</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Filter</button>
        @if($search || request('status'))
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-danger ms-1">✕</a>
        @endif
    </div>
</form>

<div class="admin-card">
    <div class="card-head">
        <h6><i class="bi bi-file-earmark-text me-2 text-warning"></i>Daftar Artikel</h6>
        <small class="text-muted">{{ $articles->total() }} total</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size:.84rem;">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Negara</th>
                    <th>Status</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th class="pe-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $i => $a)
                <tr>
                    <td class="ps-4 text-muted">{{ $articles->firstItem() + $i }}</td>
                    <td class="fw-semibold" style="max-width:220px;">
                        <div class="text-truncate">{{ $a->title }}</div>
                        @if($a->summary)
                        <div class="text-muted small text-truncate">{{ Str::limit($a->summary, 60) }}</div>
                        @endif
                    </td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $a->category }}</span></td>
                    <td class="text-muted small">{{ $a->country?->country_name ?? 'Global' }}</td>
                    <td>
                        <span class="badge {{ $a->status === 'Published' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                            {{ $a->status }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $a->author?->name ?? '—' }}</td>
                    <td class="text-muted small">{{ $a->created_at->format('d M Y') }}</td>
                    <td class="pe-4 text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.articles.destroy', $a) }}" method="POST"
                                  onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-5 text-muted">
                    <i class="bi bi-file-earmark fs-2 d-block mb-2"></i>Belum ada artikel.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($articles->hasPages())
    <div class="p-4">{{ $articles->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
