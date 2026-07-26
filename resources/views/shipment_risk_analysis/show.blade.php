@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="m-0"><i class="bi bi-shield-check me-2 text-success"></i>{{ __('monitoring.shipment_risk_title') }}</h2>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('shipment-risk-analysis.analyse', $analysis->shipment_id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-repeat me-1"></i> {{ __('monitoring.reanalyse') }}
                </button>
            </form>
            <a href="{{ route('shipment-risk-analysis.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('buttons.back') }}
            </a>
        </div>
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

    @php
        $badgeClass = match($analysis->risk_level) {
            'LOW'    => 'bg-success-subtle text-success',
            'MEDIUM' => 'bg-warning-subtle text-warning',
            'HIGH'   => 'bg-danger-subtle text-danger',
            default  => 'bg-secondary-subtle text-secondary',
        };
        $shipment = $analysis->shipment;
    @endphp

    <div class="row g-4">

        {{-- Overall Score --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
                    <h5 class="mb-0 fw-bold">{{ __('monitoring.overall_score') }}</h5>
                </div>
                <div class="card-body p-4 text-center d-flex flex-column justify-content-center">
                    <div class="display-1 fw-bold mb-2">{{ number_format($analysis->shipment_risk_score, 1) }}</div>
                    <span class="badge {{ $badgeClass }} fs-5 px-4 py-2">{{ $analysis->risk_level }}</span>
                </div>
            </div>
        </div>

        {{-- Breakdown --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
                    <h5 class="mb-0 fw-bold">{{ __('monitoring.analysis_breakdown') }}</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="border rounded p-3 text-center h-100">
                                <div class="text-muted small mb-1">{{ __('monitoring.route_risk_score') }}</div>
                                <div class="fs-3 fw-semibold">{{ number_format($analysis->route_risk_score, 1) }}</div>
                                <div class="text-muted small">{{ __('monitoring.route_risk_basis') }}</div>
                                @if($shipment->routeRiskAnalysis)
                                <a href="{{ route('route-risk-analysis.show', $shipment->routeRiskAnalysis->id) }}"
                                   class="btn btn-sm btn-outline-info mt-2">
                                    <i class="bi bi-eye me-1"></i>{{ __('monitoring.view_route_details') }}
                                </a>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <div class="text-muted small mb-1">{{ __('monitoring.overall_country_risk') }}</div>
                                <div class="fs-3 fw-semibold text-muted">—</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="border rounded p-3 bg-light">
                                <div class="fw-bold mb-2">{{ __('monitoring.analysis_summary') }}</div>
                                <p class="mb-0 text-muted">{{ $analysis->analysis_summary ?: __('monitoring.no_summary') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Shipment Details --}}
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius:16px;">
                <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-primary"></i>{{ __('monitoring.shipment_details') }}</h5>
                        <a href="{{ route('shipments.show', $shipment->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>{{ __('monitoring.view_shipment') }}
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="text-muted small">{{ __('shipments.code') }}</div>
                            <div class="fw-semibold font-monospace">{{ $shipment->shipment_code }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-muted small">{{ __('shipments.status') }}</div>
                            <div class="fw-semibold">{{ $shipment->shipment_status }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-muted small">{{ __('shipments.departure') }}</div>
                            <div class="fw-semibold">{{ $shipment->departure_date?->format('d M Y') ?? '—' }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-muted small">{{ __('shipments.est_arrival') }}</div>
                            <div class="fw-semibold">{{ $shipment->estimated_arrival?->format('d M Y') ?? '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">{{ __('shipments.origin') }}</div>
                            <div class="fw-semibold">{{ $shipment->originPort->port_name ?? '—' }} ({{ $shipment->originCountry->country_name ?? '—' }})</div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small">{{ __('shipments.destination') }}</div>
                            <div class="fw-semibold">{{ $shipment->destinationPort->port_name ?? '—' }} ({{ $shipment->destinationCountry->country_name ?? '—' }})</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top p-3 text-muted small" style="border-radius:0 0 16px 16px;">
                    {{ __('monitoring.last_analysed') }}: {{ $analysis->updated_at->format('d M Y, H:i:s') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
