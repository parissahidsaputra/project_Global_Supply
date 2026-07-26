@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Back + Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('countries.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> {{ __('buttons.back') }}
            </a>
            <div>
                <h2 class="m-0 d-flex align-items-center gap-2">
                    @if($country->flag_url)
                        <img src="{{ $country->flag_url }}" width="36" alt="{{ $country->country_name }}"
                             style="border:1px solid #e5e7eb; border-radius:4px; object-fit:cover; height:24px;">
                    @endif
                    {{ $country->country_name }}
                </h2>
                <p class="text-muted mb-0 mt-1 small">{{ __('countries.title') }}</p>
            </div>
        </div>
        @if($country->status == 'Active')
            <span class="badge bg-success-subtle text-success px-3 py-2 fs-6">
                <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i> {{ __('countries.active') }}
            </span>
        @else
            <span class="badge bg-danger-subtle text-danger px-3 py-2 fs-6">
                <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i> {{ __('countries.inactive') }}
            </span>
        @endif
    </div>

    <div class="row g-4">

        {{-- Identity Card --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-header bg-primary text-white p-4" style="border-radius:16px 16px 0 0;">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>{{ __('countries.country') }}</h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted small">ISO2</dt>
                        <dd class="col-sm-7"><span class="badge bg-secondary-subtle text-secondary">{{ $country->iso2_code }}</span></dd>

                        <dt class="col-sm-5 text-muted small">ISO3</dt>
                        <dd class="col-sm-7"><span class="badge bg-secondary-subtle text-secondary">{{ $country->iso3_code }}</span></dd>

                        <dt class="col-sm-5 text-muted small">{{ __('countries.capital') }}</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $country->capital_city ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted small">{{ __('countries.region') }}</dt>
                        <dd class="col-sm-7"><span class="badge bg-info-subtle text-info">{{ $country->region ?? '—' }}</span></dd>

                        <dt class="col-sm-5 text-muted small">Sub-Region</dt>
                        <dd class="col-sm-7 text-muted">{{ $country->sub_region ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted small">Lat</dt>
                        <dd class="col-sm-7 font-monospace small">{{ $country->latitude ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted small">Lng</dt>
                        <dd class="col-sm-7 font-monospace small">{{ $country->longitude ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Economic & Currency Info --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-header bg-success text-white p-4" style="border-radius:16px 16px 0 0;">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-currency-exchange me-2"></i>{{ __('countries.currency') }}</h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted small">{{ __('countries.currency') }}</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-success-subtle text-success fw-bold">{{ $country->currency_code ?? '—' }}</span>
                        </dd>

                        <dt class="col-sm-5 text-muted small">{{ __('comparison.currency') }}</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $country->currency_name ?? '—' }}</dd>

                        @if($latestRate = $country->exchangeRates->first())
                        <dt class="col-sm-5 text-muted small">{{ __('comparison.exchange_rate') }}</dt>
                        <dd class="col-sm-7">
                            <span class="fw-bold">{{ number_format($latestRate->exchange_rate, 4) }}</span>
                            <small class="text-muted d-block">vs USD — {{ $latestRate->updated_at->diffForHumans() }}</small>
                        </dd>
                        @else
                        <dt class="col-sm-5 text-muted small">{{ __('comparison.exchange_rate') }}</dt>
                        <dd class="col-sm-7 text-muted">{{ __('messages.no_exchange') }}</dd>
                        @endif
                    </dl>

                    @if($country->exchangeRates->count() > 0)
                    <hr>
                    <div class="text-muted small fw-bold mb-2">{{ __('currency.exchange_intel') }}</div>
                    @foreach($country->exchangeRates->take(3) as $rate)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-secondary-subtle text-secondary">{{ $rate->target_currency }}</span>
                        <span class="fw-bold">{{ number_format($rate->exchange_rate, 4) }}</span>
                        <small class="text-muted">{{ $rate->updated_at->format('d M Y') }}</small>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- Ports Connected --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-header bg-warning text-dark p-4" style="border-radius:16px 16px 0 0;">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-water me-2"></i>{{ __('sidebar.ports') }}</h6>
                </div>
                <div class="card-body p-4">
                    @if($country->ports->count() > 0)
                        <div class="mb-3">
                            <span class="badge bg-warning-subtle text-warning fs-6 px-3 py-2">
                                {{ $country->ports->count() }} {{ __('sidebar.ports') }}
                            </span>
                        </div>
                        @foreach($country->ports->take(5) as $port)
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <div>
                                <div class="fw-semibold small">{{ $port->port_name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $port->city ?? '' }} · {{ $port->port_code }}</div>
                            </div>
                            @if($port->status == 'Active')
                                <span class="badge bg-success-subtle text-success">{{ __('ports.operational') }}</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">{{ __('ports.offline_inactive') }}</span>
                            @endif
                        </div>
                        @endforeach
                        @if($country->ports->count() > 5)
                            <div class="text-muted small text-center mt-2">
                                + {{ $country->ports->count() - 5 }} {{ __('app.total') }}
                            </div>
                        @endif
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-water fs-2 d-block mb-2"></i>
                            {{ __('messages.no_ports') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Weather Conditions --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0" style="border-radius:16px;">
                <div class="card-header bg-info text-white p-4" style="border-radius:16px 16px 0 0;">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-cloud-sun me-2"></i>{{ __('weather.title') }}</h6>
                </div>
                <div class="card-body p-4">
                    @if($country->weatherData->count() > 0)
                        @foreach($country->weatherData->take(3) as $weather)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-info-subtle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                    <i class="bi bi-thermometer-half text-info"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $weather->temperature }}°C</div>
                                    <div class="text-muted small">{{ __('weather.humidity') }}: {{ $weather->humidity }}% · {{ __('weather.wind_speed') }}: {{ $weather->wind_speed }} kph</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-info-subtle text-info">{{ $weather->weather_condition }}</span>
                                <div class="text-muted small mt-1">{{ $weather->updated_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-cloud fs-2 d-block mb-2"></i>
                            {{ __('messages.no_weather') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Latest News --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0" style="border-radius:16px;">
                <div class="card-header bg-dark text-white p-4" style="border-radius:16px 16px 0 0;">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-newspaper me-2"></i>{{ __('dashboard.recent_news') }}</h6>
                </div>
                <div class="card-body p-4">
                    @if($country->newsArticles->count() > 0)
                        @foreach($country->newsArticles->take(3) as $news)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="fw-semibold small mb-1">{{ Str::limit($news->title, 80) }}</div>
                            <div class="text-muted small mb-2">{{ Str::limit($news->summary, 100) }}</div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="badge bg-secondary-subtle text-secondary">{{ $news->source_name ?: $news->source }}</span>
                                @php $readUrl = $news->article_url ?: $news->url ?: null; @endphp
                                @if($readUrl && str_starts_with($readUrl, 'http'))
                                    <a href="{{ $readUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark">
                                        {{ __('buttons.read') }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-newspaper fs-2 d-block mb-2"></i>
                            {{ __('messages.no_news') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
