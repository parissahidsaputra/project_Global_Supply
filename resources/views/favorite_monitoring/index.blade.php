@extends('layouts.app')

@section('content')
<div class="container-fluid pb-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="m-0"><i class="bi bi-bookmark-star me-2 text-warning"></i>{{ __('favorites.title') }}</h2>
            <div class="text-muted mt-1 small">{{ __('favorites.subtitle', ['count' => count($monitoredData)]) }}</div>
        </div>
        {{-- Only the watchlist badge — Compare Countries button removed --}}
        <span class="badge bg-warning-subtle text-warning px-3 py-2">
            <i class="bi bi-star-fill me-1"></i> {{ __('favorites.watchlist') }}
        </span>
    </div>

    @if(count($monitoredData) === 0)
        {{-- Empty State --}}
        <div class="card shadow-sm border-0 mb-4 text-center" style="border-radius: 16px;">
            <div class="card-body py-5">
                <i class="bi bi-star text-muted mb-3" style="font-size: 3rem;"></i>
                <h4 class="text-muted fw-bold">{{ __('favorites.empty_title') }}</h4>
                <p class="text-muted">{{ __('favorites.empty_body') }}</p>
                {{-- Guide user to Dashboard instead of Country Comparison --}}
                <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3 px-4">
                    <i class="bi bi-speedometer2 me-2"></i>{{ __('sidebar.dashboard') }}
                </a>
            </div>
        </div>
    @else
        {{-- Controls: Search & Risk Filter --}}
        <div class="row mb-4 g-3 align-items-center">
            <div class="col-md-6 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="search-input" class="form-control border-start-0"
                           placeholder="{{ __('favorites.search_placeholder') }}">
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <select id="risk-filter" class="form-select">
                    <option value="ALL">{{ __('favorites.all_risk_levels') }}</option>
                    <option value="LOW">{{ __('favorites.low_risk') }}</option>
                    <option value="MEDIUM">{{ __('favorites.medium_risk') }}</option>
                    <option value="HIGH">{{ __('favorites.high_risk') }}</option>
                </select>
            </div>
        </div>

        {{-- Monitoring Table --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="fav-table"
                           style="border-radius: 16px; overflow: hidden;">
                        <thead class="table-light">
                            <tr>
                                <th class="p-3">{{ __('favorites.country') }}</th>
                                <th class="p-3 text-center">{{ __('favorites.overall_risk') }}</th>
                                <th class="p-3 text-center">{{ __('favorites.gdp') }}</th>
                                <th class="p-3 text-center">{{ __('favorites.inflation') }}</th>
                                <th class="p-3 text-center">{{ __('favorites.exchange_rate') }}</th>
                                <th class="p-3 text-center">{{ __('favorites.weather') }}</th>
                                <th class="p-3 text-center">{{ __('favorites.news_sentiment') }}</th>
                                <th class="p-3 text-center">{{ __('favorites.last_updated') }}</th>
                                <th class="p-3 text-end">{{ __('favorites.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monitoredData as $row)
                                @php
                                    $lvl     = $row['risk_level'];
                                    $bgClass = $lvl === 'HIGH'
                                        ? 'bg-danger'
                                        : ($lvl === 'MEDIUM' ? 'bg-warning text-dark' : 'bg-success text-white');
                                    $ns      = $row['news_sentiment'];
                                    $nsClass = $ns === 'Positive' ? 'success'
                                        : ($ns === 'Negative' ? 'danger' : 'secondary');
                                @endphp
                                <tr class="fav-row"
                                    data-name="{{ strtolower($row['name']) }}"
                                    data-risk="{{ $lvl }}"
                                    id="row-{{ $row['id'] }}">
                                    <td class="p-3 fw-bold">
                                        @if($row['flag'])
                                            <img src="{{ $row['flag'] }}" width="24" class="me-2"
                                                 style="border:1px solid #ddd; border-radius:3px;">
                                        @endif
                                        {{ $row['name'] }}
                                    </td>
                                    <td class="p-3 text-center">
                                        <span class="badge px-3 py-2 {{ $bgClass }}">
                                            {{ $row['risk_score'] }} ({{ $lvl }})
                                        </span>
                                    </td>
                                    <td class="p-3 text-center">{{ $row['gdp'] }}</td>
                                    <td class="p-3 text-center">{{ $row['inflation'] }}</td>
                                    <td class="p-3 text-center">{{ $row['exchange_rate'] }}</td>
                                    <td class="p-3 text-center">
                                        {{ $row['weather'] }}<br>
                                        <small class="text-muted">{{ $row['temperature'] }}</small>
                                    </td>
                                    <td class="p-3 text-center">
                                        <span class="badge bg-{{ $nsClass }}">{{ $ns }}</span>
                                    </td>
                                    <td class="p-3 text-center text-muted small">{{ $row['last_updated'] }}</td>
                                    <td class="p-3 text-center">
                                        {{-- Only the Remove button remains --}}
                                        <button class="btn btn-sm btn-outline-danger remove-btn"
                                                data-id="{{ $row['id'] }}"
                                                title="{{ __('buttons.remove') }}">
                                            <i class="bi bi-trash"></i> {{ __('buttons.remove') }}
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Search & Risk Filter ──────────────────────────────────────────
    const searchInput = document.getElementById('search-input');
    const riskFilter  = document.getElementById('risk-filter');
    const rows        = document.querySelectorAll('.fav-row');

    function filterTable() {
        if (!searchInput) return;
        const q = searchInput.value.toLowerCase();
        const r = riskFilter.value;
        rows.forEach(row => {
            const name    = row.getAttribute('data-name');
            const risk    = row.getAttribute('data-risk');
            const match   = name.includes(q) && (r === 'ALL' || risk === r);
            row.style.display = match ? '' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterTable);
    if (riskFilter)  riskFilter.addEventListener('change', filterTable);

    // ── Per-row Remove ────────────────────────────────────────────────
    document.querySelectorAll('.remove-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('{{ __('messages.confirm_remove') }}')) return;

            const id  = this.getAttribute('data-id');
            const row = document.getElementById('row-' + id);
            this.disabled = true;

            fetch(`/favorite-monitoring/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    row.remove();
                    if (document.querySelectorAll('.fav-row').length === 0) {
                        location.reload();
                    }
                }
            })
            .catch(err => {
                console.error(err);
                alert('{{ __('messages.error_removing') }}');
                this.disabled = false;
            });
        });
    });
});
</script>
@endsection
