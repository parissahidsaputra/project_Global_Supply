@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Back + Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('ports.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> {{ __('buttons.back') }}
            </a>
            <div>
                <h2 class="m-0">
                    <i class="bi bi-water me-2 text-primary"></i>{{ $port->port_name }}
                </h2>
                <p class="text-muted mb-0 mt-1 small">{{ __('ports.title') }} · <span class="font-monospace">{{ $port->port_code }}</span></p>
            </div>
        </div>
        @if($port->status == 'Active')
            <span class="badge bg-success-subtle text-success px-3 py-2 fs-6">
                <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i> {{ __('ports.operational') }}
            </span>
        @else
            <span class="badge bg-danger-subtle text-danger px-3 py-2 fs-6">
                <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i> {{ __('ports.offline_inactive') }}
            </span>
        @endif
    </div>

    <div class="row g-4">

        {{-- Port Identity --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-header bg-primary text-white p-4" style="border-radius:16px 16px 0 0;">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>{{ __('ports.port_name') }}</h6>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted small">{{ __('ports.un_locode') }}</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-primary-subtle text-primary fw-bold font-monospace">{{ $port->port_code }}</span>
                        </dd>

                        <dt class="col-sm-5 text-muted small">{{ __('ports.port_name') }}</dt>
                        <dd class="col-sm-7 fw-semibold">{{ $port->port_name }}</dd>

                        <dt class="col-sm-5 text-muted small">{{ __('ports.city') }}</dt>
                        <dd class="col-sm-7">{{ $port->city ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted small">{{ __('ports.country') }}</dt>
                        <dd class="col-sm-7">
                            @if($port->country)
                                <div class="d-flex align-items-center gap-2">
                                    @if($port->country->flag_url)
                                        <img src="{{ $port->country->flag_url }}" width="24" alt=""
                                             style="border:1px solid #e5e7eb;border-radius:3px;height:16px;object-fit:cover;">
                                    @endif
                                    <span class="fw-semibold">{{ $port->country->country_name }}</span>
                                    <span class="badge bg-secondary-subtle text-secondary">{{ $port->country->iso2_code }}</span>
                                </div>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted small">Lat</dt>
                        <dd class="col-sm-7 font-monospace small">{{ $port->latitude ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted small">Lng</dt>
                        <dd class="col-sm-7 font-monospace small">{{ $port->longitude ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted small">{{ __('ports.status') }}</dt>
                        <dd class="col-sm-7">
                            @if($port->status == 'Active')
                                <span class="badge bg-success-subtle text-success">{{ __('ports.operational') }}</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">{{ __('ports.offline_inactive') }}</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Connected Country Info --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-header bg-success text-white p-4" style="border-radius:16px 16px 0 0;">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-globe-americas me-2"></i>{{ __('countries.title') }}</h6>
                </div>
                <div class="card-body p-4">
                    @if($port->country)
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">{{ __('countries.region') }}</div>
                            <span class="badge bg-info-subtle text-info">{{ $port->country->region ?? '—' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">Sub-Region</div>
                            <div class="fw-semibold">{{ $port->country->sub_region ?? '—' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">{{ __('countries.currency') }}</div>
                            <span class="badge bg-success-subtle text-success fw-bold">{{ $port->country->currency_code ?? '—' }}</span>
                            <small class="text-muted d-block">{{ $port->country->currency_name ?? '' }}</small>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">{{ __('countries.status') }}</div>
                            @if($port->country->status == 'Active')
                                <span class="badge bg-success-subtle text-success">{{ __('countries.active') }}</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">{{ __('countries.inactive') }}</span>
                            @endif
                        </div>

                        @if($port->country->weatherData && $port->country->weatherData->count() > 0)
                        @php $latestWeather = $port->country->weatherData->first(); @endphp
                        <div class="col-12">
                            <hr>
                            <div class="text-muted small fw-bold mb-2"><i class="bi bi-cloud-sun me-1"></i> {{ __('weather.title') }}</div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-info-subtle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                                    <i class="bi bi-thermometer-half text-info"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $latestWeather->temperature }}°C
                                        <span class="badge bg-info-subtle text-info ms-1">{{ $latestWeather->weather_condition }}</span>
                                    </div>
                                    <small class="text-muted">{{ __('weather.humidity') }} {{ $latestWeather->humidity }}% · {{ __('weather.wind_speed') }} {{ $latestWeather->wind_speed }} kph · {{ $latestWeather->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                    @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-globe2 fs-2 d-block mb-2"></i>
                        {{ __('messages.no_countries') }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Map Coordinates Panel --}}
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius:16px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2 text-danger"></i>{{ __('ports.coordinates') }}</h6>
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <div class="bg-light rounded p-3 text-center" style="border-radius:12px;">
                                <div class="text-muted small mb-1">Lat</div>
                                <div class="fw-bold font-monospace fs-5">{{ $port->latitude ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light rounded p-3 text-center" style="border-radius:12px;">
                                <div class="text-muted small mb-1">Lng</div>
                                <div class="fw-bold font-monospace fs-5">{{ $port->longitude ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            @if($port->latitude && $port->longitude)
                            <a href="https://www.google.com/maps?q={{ $port->latitude }},{{ $port->longitude }}"
                               target="_blank" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-map me-2"></i>Google Maps
                            </a>
                            @else
                            <div class="text-muted text-center">{{ __('messages.no_results') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
