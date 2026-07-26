@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="m-0"><i class="bi bi-newspaper me-2 text-primary"></i>{{ __('news.title') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('news.subtitle') }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            {{-- Manual sync button --}}
            @if(Route::has('news.sync'))
            <form action="{{ route('news.sync') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-repeat me-1"></i> Sync Feed
                </button>
            </form>
            @endif
            <span class="badge bg-dark-subtle text-dark px-3 py-2 fs-6">
                <i class="bi bi-rss me-1"></i> {{ __('app.intel_feed') }}
            </span>
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Sentiment Summary Cards --}}
    @php
        $allNews  = $newsArticles->getCollection();
        $positive = $allNews->filter(fn($n) => strtolower($n->sentiment ?? '') === 'positive')->count();
        $negative = $allNews->filter(fn($n) => strtolower($n->sentiment ?? '') === 'negative')->count();
        $neutral  = $allNews->filter(fn($n) => !in_array(strtolower($n->sentiment ?? ''), ['positive','negative']))->count();
        $sources  = $allNews->filter(fn($n) => $n->source_display)->unique('source_display')->count();
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-newspaper text-primary fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('news.total_articles') }}</div>
                        <div class="fw-bold fs-4">{{ $newsArticles->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-emoji-smile text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('news.positive_sentiment') }}</div>
                        <div class="fw-bold fs-4">{{ $positive }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-emoji-frown text-danger fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('news.negative_sentiment') }}</div>
                        <div class="fw-bold fs-4">{{ $negative }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-broadcast text-secondary fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('news.sources') }}</div>
                        <div class="fw-bold fs-4">{{ $sources }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- News Card Feed --}}
    <div class="row g-4">
        @forelse($newsArticles as $news)
        @php
            $sent        = strtolower($news->sentiment ?? '');
            $sentBadge   = $sent === 'positive' ? 'bg-success' : ($sent === 'negative' ? 'bg-danger' : 'bg-secondary');
            $sentLabel   = $sent === 'positive' ? __('news.positive') : ($sent === 'negative' ? __('news.negative') : __('news.neutral'));
            $borderColor = $sent === 'positive' ? '#198754' : ($sent === 'negative' ? '#DC3545' : '#6c757d');

            // Use the real article URL from GNews — article_url preferred, url as fallback
            // Never fall back to a Laravel route or internal page
            $readUrl     = $news->article_url ?: $news->url ?: null;
            $hasRealUrl  = $readUrl && str_starts_with($readUrl, 'http');

            $sourceLabel = $news->source_name ?: $news->source ?: __('news.unknown_source');
            $imageUrl    = $news->image_url ?? null;
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100 news-card"
                 style="border-radius:16px; border-left:4px solid {{ $borderColor }} !important; transition:transform 0.15s,box-shadow 0.15s; overflow:hidden;">

                {{-- Thumbnail --}}
                @if($imageUrl)
                <div style="height:160px; overflow:hidden; background:#f1f5f9;">
                    <img src="{{ $imageUrl }}"
                         alt="{{ Str::limit($news->title, 60) }}"
                         style="width:100%;height:100%;object-fit:cover;"
                         loading="lazy"
                         onerror="this.parentElement.style.display='none'">
                </div>
                @endif

                <div class="card-body p-4">
                    {{-- Meta Row --}}
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            @if($news->country && $news->country->flag_url)
                                <img src="{{ $news->country->flag_url }}" width="20" alt=""
                                     style="border:1px solid #e5e7eb;border-radius:2px;height:14px;object-fit:cover;">
                                <span class="text-muted small fw-semibold">{{ $news->country->country_name }}</span>
                            @else
                                <span class="text-muted small fw-semibold">
                                    <i class="bi bi-globe2 me-1"></i>{{ __('news.global') }}
                                </span>
                            @endif
                        </div>
                        <span class="badge {{ $sentBadge }}">{{ $sentLabel }}</span>
                    </div>

                    {{-- Title --}}
                    <h6 class="fw-bold mb-2 lh-sm" style="font-size:.92rem;">
                        {{ $news->title }}
                    </h6>

                    {{-- Description --}}
                    @if($news->description)
                    <p class="text-muted small mb-3" style="line-height:1.5;">
                        {{ Str::limit($news->description, 130) }}
                    </p>
                    @endif

                    {{-- Footer --}}
                    <div class="d-flex align-items-end justify-content-between mt-auto">
                        <div>
                            {{-- Source badge --}}
                            <span class="badge bg-primary-subtle text-primary">
                                <i class="bi bi-building me-1"></i>{{ $sourceLabel }}
                            </span>
                            {{-- Date --}}
                            @if($news->published_at)
                            <div class="text-muted mt-1" style="font-size:.7rem;">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $news->published_at->format('d M Y') }}
                            </div>
                            @endif
                        </div>

                        {{-- Read Article — opens original source in new tab --}}
                        @if($hasRealUrl)
                        <a href="{{ $readUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-sm btn-primary flex-shrink-0 ms-2">
                            {{ __('news.read_article') }}
                            <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                        @else
                        <button class="btn btn-sm btn-outline-secondary flex-shrink-0 ms-2" disabled>
                            <i class="bi bi-slash-circle me-1"></i>{{ __('news.url_unavailable') }}
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow-sm border-0 text-center py-5" style="border-radius:16px;">
                <div class="card-body">
                    <i class="bi bi-newspaper fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">{{ __('messages.no_news') }}</h5>
                    <p class="text-muted small">{{ __('messages.intel_populates') }}</p>
                    @if(Route::has('news.sync'))
                    <form action="{{ route('news.sync') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-arrow-repeat me-2"></i>{{ __('news.sync_now') }}
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($newsArticles->hasPages())
    <div class="mt-4">
        {{ $newsArticles->links('pagination::bootstrap-5') }}
    </div>
    @endif

</div>
@endsection

@section('scripts')
<style>
.news-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12) !important;
}
</style>
@endsection
