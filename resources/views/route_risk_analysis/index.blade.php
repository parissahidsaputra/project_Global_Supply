@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="m-0"><i class="bi bi-graph-up-arrow me-2 text-info"></i>{{ __('monitoring.route_risk_title') }}</h2>
        </div>
        <form action="{{ route('route-risk-analysis.analyse-all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-warning"
                    onclick="return confirm('{{ __('monitoring.analyse_all_confirm') }}')">
                <i class="bi bi-lightning-charge me-1"></i> {{ __('monitoring.analyse_all') }}
            </button>
        </form>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow-sm border-0" style="border-radius:16px;">
        {{-- Filter --}}
        <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
            <form action="{{ route('route-risk-analysis.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <select name="risk_level" class="form-select">
                        <option value="">{{ __('monitoring.risk_level') }}…</option>
                        @foreach($riskLevels as $level)
                            <option value="{{ $level }}" {{ request('risk_level') == $level ? 'selected' : '' }}>{{ $level }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-search me-1"></i> {{ __('buttons.filter') }}
                    </button>
                </div>
                <div class="col-auto">
                    <a href="{{ route('route-risk-analysis.index') }}" class="btn btn-outline-danger">
                        <i class="bi bi-x-circle me-1"></i> {{ __('buttons.reset') }}
                    </a>
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>{{ __('shipments.code') }}</th>
                            <th>{{ __('monitoring.route_risk_title') }}</th>
                            <th class="text-center">{{ __('monitoring.origin_country_risk') }}</th>
                            <th class="text-center">{{ __('monitoring.dest_country_risk') }}</th>
                            <th class="text-center">{{ __('monitoring.weather_risk') }}</th>
                            <th class="text-center">
                                <a href="?sort_by=route_score&sort_dir={{ request('sort_dir') == 'asc' ? 'desc' : 'asc' }}&risk_level={{ request('risk_level') }}"
                                   class="text-decoration-none text-dark">
                                    {{ __('monitoring.route_score') }}
                                    {!! request('sort_by')=='route_score'?(request('sort_dir')=='asc'?'<i class="bi bi-caret-up-fill"></i>':'<i class="bi bi-caret-down-fill"></i>'):'' !!}
                                </a>
                            </th>
                            <th class="text-center">{{ __('monitoring.risk_level') }}</th>
                            <th class="pe-4 text-center">{{ __('ports.details') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($analyses as $index => $analysis)
                        @php
                            $badgeClass = match($analysis->risk_level) {
                                'LOW'    => 'bg-success-subtle text-success',
                                'MEDIUM' => 'bg-warning-subtle text-warning',
                                'HIGH'   => 'bg-danger-subtle text-danger',
                                default  => 'bg-secondary-subtle text-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted small">{{ $analyses->firstItem() + $index }}</td>
                            <td class="font-monospace fw-bold text-primary">{{ $analysis->shipment->shipment_code ?? '—' }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ $analysis->shipment->originPort->port_name ?? '—' }}
                                    <i class="bi bi-arrow-right mx-1"></i>
                                    {{ $analysis->shipment->destinationPort->port_name ?? '—' }}
                                </small>
                            </td>
                            <td class="text-center">{{ number_format($analysis->origin_country_risk, 1) }}</td>
                            <td class="text-center">{{ number_format($analysis->destination_country_risk, 1) }}</td>
                            <td class="text-center">{{ number_format($analysis->weather_risk, 1) }}</td>
                            <td class="text-center fw-bold">{{ number_format($analysis->route_score, 1) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $badgeClass }}">{{ $analysis->risk_level }}</span>
                            </td>
                            <td class="pe-4 text-center">
                                <a href="{{ route('route-risk-analysis.show', $analysis->id) }}"
                                   class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye me-1"></i> {{ __('buttons.view') }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-graph-up fs-2 d-block mb-2"></i>
                                {{ __('monitoring.no_route_analyses') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-top p-4" style="border-radius:0 0 16px 16px;">
            {{ $analyses->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
