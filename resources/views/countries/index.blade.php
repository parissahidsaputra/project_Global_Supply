@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="m-0"><i class="bi bi-globe-americas me-2 text-primary"></i>{{ __('countries.title') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('countries.subtitle') }}</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">
            <i class="bi bi-shield-check me-1"></i> {{ __('app.read_only') }}
        </span>
    </div>

    {{-- Search & Filter Panel (primary control) --}}
    <div class="card shadow-sm border-0 mb-3" style="border-radius: 16px;">
        <div class="card-body py-3 px-4">
            <form action="{{ route('countries.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-semibold mb-1">{{ __('countries.search_country') }}</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0"
                               placeholder="{{ __('countries.search_placeholder') }}" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1">{{ __('countries.region') }}</label>
                    <select name="region" class="form-select form-select-sm">
                        <option value="">{{ __('countries.all_regions') }}</option>
                        @foreach($regions as $region)
                            <option value="{{ $region }}" {{ request('region') == $region ? 'selected' : '' }}>{{ $region }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small fw-semibold mb-1">{{ __('countries.status') }}</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">{{ __('countries.all_statuses') }}</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>{{ __('countries.active') }}</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>{{ __('countries.inactive') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-funnel me-1"></i> {{ __('buttons.filter') }}
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('countries.index') }}" class="btn btn-outline-secondary btn-sm w-100" title="{{ __('buttons.reset') }}">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Countries Table --}}
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-white border-bottom px-4 py-3" style="border-radius:16px 16px 0 0;">
            <div class="d-flex align-items-center justify-content-between">
                <span class="fw-semibold text-muted small">
                    <i class="bi bi-table me-1 text-primary"></i>
                    {{ $countries->total() }} {{ __('countries.total_countries') }}
                    @if(request('search') || request('region') || request('status'))
                        &nbsp;·&nbsp; <span class="text-primary">{{ $countries->count() }} {{ __('countries.filtered_results') }}</span>
                    @endif
                </span>
                <small class="text-muted">
                    {{ __('app.showing', ['from' => $countries->firstItem() ?? 0, 'to' => $countries->lastItem() ?? 0, 'total' => $countries->total()]) }}
                </small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>
                                <a href="?sort_by=country_name&sort_dir={{ request('sort_dir') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&region={{ request('region') }}&status={{ request('status') }}" class="text-decoration-none text-dark">
                                    {{ __('countries.country') }} {!! request('sort_by') == 'country_name' ? (request('sort_dir') == 'asc' ? '<i class="bi bi-caret-up-fill"></i>' : '<i class="bi bi-caret-down-fill"></i>') : '' !!}
                                </a>
                            </th>
                            <th>{{ __('countries.iso_codes') }}</th>
                            <th>{{ __('countries.capital') }}</th>
                            <th>
                                <a href="?sort_by=region&sort_dir={{ request('sort_dir') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&region={{ request('region') }}&status={{ request('status') }}" class="text-decoration-none text-dark">
                                    {{ __('countries.region') }} {!! request('sort_by') == 'region' ? (request('sort_dir') == 'asc' ? '<i class="bi bi-caret-up-fill"></i>' : '<i class="bi bi-caret-down-fill"></i>') : '' !!}
                                </a>
                            </th>
                            <th>{{ __('countries.currency') }}</th>
                            <th>{{ __('countries.status') }}</th>
                            <th class="pe-4 text-center">{{ __('sidebar.dashboard') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($countries as $index => $country)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $countries->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($country->flag_url)
                                        <img src="{{ $country->flag_url }}" width="28" alt="{{ $country->country_name }}"
                                             style="border:1px solid #e5e7eb; border-radius:3px; object-fit:cover; height:18px;">
                                    @else
                                        <span class="text-muted">🏳</span>
                                    @endif
                                    <span class="fw-semibold">{{ $country->country_name }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary me-1">{{ $country->iso2_code }}</span>
                                <span class="badge bg-secondary-subtle text-secondary">{{ $country->iso3_code }}</span>
                            </td>
                            <td class="text-muted">{{ $country->capital_city ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info">{{ $country->region ?? '-' }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $country->currency_code ?? '-' }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $country->currency_name ?? '' }}</div>
                            </td>
                            <td>
                                @if($country->status == 'Active')
                                    <span class="badge bg-success-subtle text-success">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>{{ __('countries.active') }}
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>{{ __('countries.inactive') }}
                                    </span>
                                @endif
                            </td>
                            <td class="pe-4 text-center">
                                {{-- Redirect to Dashboard and auto-select this country --}}
                                <a href="{{ route('dashboard') }}?country_id={{ $country->id }}"
                                   class="btn btn-sm btn-primary"
                                   title="{{ __('dashboard.title') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> {{ __('sidebar.dashboard') }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-globe2 d-block fs-2 mb-2"></i>
                                {{ __('messages.no_countries') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top p-4" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
            {{ $countries->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
