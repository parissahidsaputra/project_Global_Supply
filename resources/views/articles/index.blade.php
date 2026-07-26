@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0" style="color:#0f2557">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Artikel Analisis Rantai Pasokan
            </h4>
            <p class="mb-0 text-muted" style="font-size:.8rem">
                Analisis internal & wawasan mendalam mengenai risiko dan dinamika rantai pasokan global.
            </p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2" style="font-size:.78rem">
            <i class="bi bi-journal-text me-1"></i> Intel & Intelligence Reports
        </span>
    </div>

    {{-- Filter & Search Form --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('articles.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0"
                               placeholder="Cari judul atau kata kunci…" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="country_id" class="form-select form-select-sm">
                        <option value="">Semua Negara / Global</option>
                        @foreach($countries as $c)
                        <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->country_name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-filter me-1"></i>Filter
                    </button>
                    @if(request('search') || request('category') || request('country_id'))
                    <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Article Grid --}}
    <div class="row g-4 mb-4">
        @forelse($articles as $article)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 d-flex flex-column"
                 style="border-radius:16px; overflow:hidden; transition:transform .2s, box-shadow .2s;"
                 onmouseenter="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 24px rgba(0,0,0,0.1)';"
                 onmouseleave="this.style.transform='none';this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.1)';">
                
                @if($article->image)
                <div style="height:170px; overflow:hidden; background:#f8fafc;">
                    <img src="{{ $article->image }}" alt="{{ $article->title }}"
                         style="width:100%; height:100%; object-fit:cover;"
                         onerror="this.parentElement.style.display='none'">
                </div>
                @endif

                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge bg-primary-subtle text-primary fw-semibold" style="font-size:.7rem;">
                            {{ $article->category }}
                        </span>
                        @if($article->country)
                        <span class="text-muted small d-flex align-items-center gap-1" style="font-size:.73rem">
                            @if($article->country->flag_url)
                            <img src="{{ $article->country->flag_url }}" width="16" height="11" alt="" style="border-radius:2px; object-fit:cover;">
                            @endif
                            {{ $article->country->country_name }}
                        </span>
                        @else
                        <span class="text-muted small" style="font-size:.73rem">
                            <i class="bi bi-globe me-1"></i>Global
                        </span>
                        @endif
                    </div>

                    <h6 class="fw-bold mb-2 text-dark" style="font-size:.98rem; line-height:1.4;">
                        <a href="{{ route('articles.show', $article) }}" class="text-decoration-none text-dark hover-primary">
                            {{ $article->title }}
                        </a>
                    </h6>

                    <p class="text-muted small mb-3 flex-grow-1" style="font-size:.83rem; line-height:1.5; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                        {{ $article->summary ?: Str::limit(strip_tags($article->content), 140) }}
                    </p>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto" style="font-size:.75rem">
                        <div class="text-muted">
                            <i class="bi bi-person me-1"></i>{{ $article->author?->name ?? 'Administrator' }}
                            &bull; {{ $article->created_at->format('d M Y') }}
                        </div>
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size:.78rem">
                            Baca <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm py-5 text-center" style="border-radius:16px;">
                <div class="card-body">
                    <i class="bi bi-file-earmark-x fs-1 text-muted d-block mb-3"></i>
                    <h5 class="fw-bold text-secondary">Belum ada artikel analisis</h5>
                    <p class="text-muted small mb-0">Artikel analisis terbaru akan muncul di sini setelah diterbitkan oleh administrator.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($articles->hasPages())
    <div class="d-flex justify-content-center">
        {{ $articles->links('pagination::bootstrap-5') }}
    </div>
    @endif

</div>
@endsection
