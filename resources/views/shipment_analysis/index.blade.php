@extends('layouts.app')

@section('content')
<div class="container-fluid pb-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="m-0"><i class="bi bi-diagram-3-fill me-2 text-primary"></i>{{ __('monitoring.engine_title') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('monitoring.subtitle') }}</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">
            <i class="bi bi-cpu me-1"></i> {{ __('app.intel_analysis') }}
        </span>
    </div>

    {{-- KPI Strip --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-bold mb-2">{{ __('monitoring.total_shipments') }}</div>
                    <div class="fs-2 fw-bold text-primary">{{ number_format($stats['total_shipments'] ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-bold mb-2">{{ __('monitoring.route_risk_title') }}</div>
                    <div class="fs-2 fw-bold text-info">{{ number_format($stats['route_analysis'] ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-bold mb-2">{{ __('monitoring.shipment_risk_title') }}</div>
                    <div class="fs-2 fw-bold text-success">{{ number_format($stats['shipment_risk_analysis'] ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-bold mb-2">{{ __('monitoring.recommendations_title') }}</div>
                    <div class="fs-2 fw-bold text-warning">{{ number_format($stats['recommendations'] ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-bold mb-2">{{ __('monitoring.title') }}</div>
                    <div class="fs-2 fw-bold text-secondary">{{ number_format($stats['monitoring_records'] ?? 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Module Cards --}}
    <h5 class="fw-bold mb-3">{{ __('monitoring.engine_modules') }}</h5>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">

        {{-- 1. Shipment Management --}}
        <div class="col">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <div class="d-inline-block bg-primary bg-opacity-10 text-primary p-3 rounded-circle mb-3">
                            <i class="bi bi-box-seam fs-3"></i>
                        </div>
                        <h5 class="fw-bold">{{ __('sidebar.shipments') }}</h5>
                        <p class="text-muted small">{{ __('shipments.subtitle') }}</p>
                    </div>
                    <div class="mt-auto pt-3 border-top">
                        <a href="{{ route('shipments.index') }}" class="btn btn-primary w-100">
                            {{ __('monitoring.open_module') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Route Risk Analysis --}}
        <div class="col">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <div class="d-inline-block bg-info bg-opacity-10 text-info p-3 rounded-circle mb-3">
                            <i class="bi bi-graph-up-arrow fs-3"></i>
                        </div>
                        <h5 class="fw-bold">{{ __('monitoring.route_risk_title') }}</h5>
                        <p class="text-muted small">{{ __('monitoring.analysis_breakdown') }}</p>
                    </div>
                    <div class="mt-auto pt-3 border-top">
                        <a href="{{ route('route-risk-analysis.index') }}" class="btn btn-info text-white w-100">
                            {{ __('monitoring.open_module') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Shipment Risk Analysis --}}
        <div class="col">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <div class="d-inline-block bg-success bg-opacity-10 text-success p-3 rounded-circle mb-3">
                            <i class="bi bi-shield-check fs-3"></i>
                        </div>
                        <h5 class="fw-bold">{{ __('monitoring.shipment_risk_title') }}</h5>
                        <p class="text-muted small">{{ __('monitoring.analysis_summary') }}</p>
                    </div>
                    <div class="mt-auto pt-3 border-top">
                        <a href="{{ route('shipment-risk-analysis.index') }}" class="btn btn-success w-100">
                            {{ __('monitoring.open_module') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. Recommendations --}}
        <div class="col">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <div class="d-inline-block bg-warning bg-opacity-10 text-warning p-3 rounded-circle mb-3">
                            <i class="bi bi-lightbulb fs-3"></i>
                        </div>
                        <h5 class="fw-bold">{{ __('monitoring.recommendations_title') }}</h5>
                        <p class="text-muted small">{{ __('comparison.recommendation') }}</p>
                    </div>
                    <div class="mt-auto pt-3 border-top">
                        <a href="{{ route('shipment-recommendations.index') }}" class="btn btn-warning text-dark w-100">
                            {{ __('monitoring.open_module') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5. Shipment Monitoring --}}
        <div class="col">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <div class="d-inline-block bg-secondary bg-opacity-10 text-secondary p-3 rounded-circle mb-3">
                            <i class="bi bi-display fs-3"></i>
                        </div>
                        <h5 class="fw-bold">{{ __('monitoring.title') }}</h5>
                        <p class="text-muted small">{{ __('monitoring.subtitle') }}</p>
                    </div>
                    <div class="mt-auto pt-3 border-top">
                        <a href="{{ route('shipment-monitoring.index') }}" class="btn btn-secondary w-100">
                            {{ __('monitoring.open_module') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
