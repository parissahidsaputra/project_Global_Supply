@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="m-0"><i class="bi bi-cloud-rain me-2 text-primary"></i>{{ __('weather.title') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('weather.subtitle') }}</p>
        </div>
        <span class="badge bg-info-subtle text-info px-3 py-2 fs-6">
            <i class="bi bi-broadcast me-1"></i> {{ __('app.live_monitor') }}
        </span>
    </div>

    {{-- Country Search --}}
    <div class="card shadow-sm border-0 mb-3" style="border-radius: 16px;">
        <div class="card-body py-3 px-4">
            <form action="{{ route('weather.index') }}" method="GET">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5 col-lg-4">
                        <label class="form-label text-muted small fw-semibold mb-1">
                            {{ __('weather.search_country') }}
                        </label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   id="weather-search"
                                   class="form-control border-start-0"
                                   placeholder="{{ __('weather.search_placeholder') }}"
                                   value="{{ $search ?? '' }}"
                                   autocomplete="off">
                            @if($search)
                            <a href="{{ route('weather.index') }}"
                               class="btn btn-sm btn-outline-secondary"
                               title="{{ __('buttons.reset') }}">
                                <i class="bi bi-x-lg"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-auto d-flex align-items-end" style="padding-bottom: 1px;">
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-search me-1"></i> {{ __('buttons.search') }}
                        </button>
                    </div>
                    @if($search)
                    <div class="col-auto d-flex align-items-end" style="padding-bottom: 1px;">
                        <span class="text-muted small">
                            <i class="bi bi-funnel me-1"></i>
                            {{ $weatherData->total() }} {{ __('app.total') }}
                            {{ __('weather.results_for') }}
                            <strong>"{{ $search }}"</strong>
                        </span>
                    </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Weather Intelligence Table --}}
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-table me-2 text-primary"></i>{{ __('weather.intel_table') }}
                </h6>
                <small class="text-muted">
                    @if($weatherData->total() > 0)
                        {{ __('app.showing', [
                            'from'  => $weatherData->firstItem(),
                            'to'    => $weatherData->lastItem(),
                            'total' => $weatherData->total(),
                        ]) }}
                    @endif
                </small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>{{ __('weather.country') }}</th>
                            <th>{{ __('weather.condition') }}</th>
                            <th>{{ __('weather.temperature') }}</th>
                            <th>{{ __('weather.humidity') }}</th>
                            <th>{{ __('weather.wind_speed') }}</th>
                            <th>{{ __('weather.logistics_impact') }}</th>
                            <th>{{ __('weather.last_updated') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($weatherData as $index => $weather)
                        @php
                            $cond      = strtolower($weather->weather_condition ?? '');
                            $isSevere  = in_array($cond, ['storm','thunderstorm','hurricane','typhoon','cyclone','blizzard','tornado']);
                            $isMedium  = in_array($cond, ['heavy rain','fog','hail','snow','freezing rain']);
                            $condBadge = $isSevere
                                ? 'bg-danger-subtle text-danger'
                                : ($isMedium ? 'bg-warning-subtle text-warning' : 'bg-info-subtle text-info');
                            $impact      = $isSevere
                                ? __('weather.impact_high')
                                : ($isMedium ? __('weather.impact_medium') : __('weather.impact_low'));
                            $impactClass = $isSevere ? 'text-danger' : ($isMedium ? 'text-warning' : 'text-success');
                        @endphp
                        <tr class="{{ $isSevere ? 'table-danger' : '' }}" style="{{ $isSevere ? 'background:rgba(220,53,69,.04)' : '' }}">
                            <td class="ps-4 text-muted small">{{ $weatherData->firstItem() + $index }}</td>
                            <td class="fw-semibold">
                                @if($weather->country && $weather->country->flag_url)
                                    <img src="{{ $weather->country->flag_url }}"
                                         width="20" alt=""
                                         style="border:1px solid #e5e7eb;border-radius:2px;height:14px;object-fit:cover;"
                                         class="me-2">
                                @endif
                                {{ $weather->country->country_name ?? '—' }}
                                @if($weather->country)
                                    <span class="text-muted ms-1" style="font-size:.72rem;">
                                        {{ $weather->country->iso2_code }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $condBadge }}">
                                    @if($isSevere)
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                    @endif
                                    {{ $weather->weather_condition }}
                                </span>
                            </td>
                            <td class="fw-bold">{{ $weather->temperature }}°C</td>
                            <td>{{ $weather->humidity }}%</td>
                            <td>{{ $weather->wind_speed }} kph</td>
                            <td class="{{ $impactClass }} small fw-semibold">{{ $impact }}</td>
                            <td>
                                <small class="text-muted">{{ $weather->updated_at->diffForHumans() }}</small>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-cloud-slash fs-2 d-block mb-2"></i>
                                @if($search)
                                    {{ __('weather.no_results_for') }} <strong>"{{ $search }}"</strong>
                                @else
                                    {{ __('messages.no_weather') }}
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($weatherData->hasPages())
        <div class="card-footer bg-white border-top p-4" style="border-radius:0 0 16px 16px;">
            {{ $weatherData->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>

</div>
@endsection
