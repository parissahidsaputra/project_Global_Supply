@extends('layouts.app')

@section('content')
<div class="container-fluid" style="max-width:1000px;">

    {{-- Breadcrumb & Back --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1" style="border-radius:8px;">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Artikel
        </a>
        <span class="badge bg-primary-subtle text-primary px-3 py-2" style="font-size:.78rem">
            <i class="bi bi-file-earmark-text me-1"></i> {{ $article->category }}
        </span>
    </div>

    {{-- Article Container --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:16px; overflow:hidden;">
        
        {{-- Cover Image --}}
        @if($article->image)
        <div style="max-height:360px; overflow:hidden; background:#f8fafc;">
            <img src="{{ $article->image }}" alt="{{ $article->title }}"
                 style="width:100%; height:100%; object-fit:cover;"
                 onerror="this.parentElement.style.display='none'">
        </div>
        @endif

        <div class="card-body p-4 p-md-5">
            {{-- Header info --}}
            <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                <span class="badge bg-primary px-3 py-2" style="font-size:.78rem">{{ $article->category }}</span>
                @if($article->country)
                <span class="badge bg-light text-dark border d-flex align-items-center gap-1 px-3 py-2" style="font-size:.78rem">
                    @if($article->country->flag_url)
                    <img src="{{ $article->country->flag_url }}" width="16" height="11" alt="" style="border-radius:2px; object-fit:cover;">
                    @endif
                    {{ $article->country->country_name }}
                </span>
                @else
                <span class="badge bg-light text-dark border px-3 py-2" style="font-size:.78rem">
                    <i class="bi bi-globe me-1"></i> Global / Rantai Pasokan Internasional
                </span>
                @endif
            </div>

            <h2 class="fw-bold mb-3 text-dark" style="font-size:1.8rem; line-height:1.35; color:#0f2557;">
                {{ $article->title }}
            </h2>

            <div class="d-flex align-items-center gap-3 text-muted pb-4 border-bottom mb-4" style="font-size:.82rem">
                <div><i class="bi bi-person-circle me-1 text-primary"></i> <strong>{{ $article->author?->name ?? 'Administrator' }}</strong></div>
                <div>&bull;</div>
                <div><i class="bi bi-calendar3 me-1"></i> {{ $article->created_at->format('d M Y H:i') }} UTC</div>
            </div>

            {{-- Summary Lead --}}
            @if($article->summary)
            <div class="p-3 rounded mb-4" style="background:#eff6ff; border-left:4px solid #2563eb; font-size:.95rem; line-height:1.6; color:#1e293b;">
                <strong>Ringkasan Analisis:</strong> {{ $article->summary }}
            </div>
            @endif

            {{-- Main Content --}}
            <div class="article-content" style="font-size:1rem; line-height:1.8; color:#334155; white-space:pre-line;">
                {!! nl2br(e($article->content)) !!}
            </div>
        </div>
    </div>

    {{-- Related Articles --}}
    @if($relatedArticles->count() > 0)
    <div class="mb-4">
        <h5 class="fw-bold mb-3" style="color:#0f2557"><i class="bi bi-journal-bookmark me-2 text-primary"></i>Artikel Analisis Terkait</h5>
        <div class="row g-3">
            @foreach($relatedArticles as $rel)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-3" style="border-radius:12px;">
                    <span class="badge bg-secondary-subtle text-secondary w-auto mb-2 me-auto" style="font-size:.68rem">{{ $rel->category }}</span>
                    <h6 class="fw-bold mb-2" style="font-size:.88rem;">
                        <a href="{{ route('articles.show', $rel) }}" class="text-decoration-none text-dark">
                            {{ Str::limit($rel->title, 55) }}
                        </a>
                    </h6>
                    <div class="text-muted mt-auto" style="font-size:.73rem">
                        <i class="bi bi-calendar3 me-1"></i>{{ $rel->created_at->format('d M Y') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
