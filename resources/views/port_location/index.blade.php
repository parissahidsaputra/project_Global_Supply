@extends('layouts.app')

@section('content')
<div class="container-fluid pb-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="m-0"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>{{ __('ports.interactive_map') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('ports.subtitle') }}</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">
            <i class="bi bi-shield-check me-1"></i> {{ __('app.read_only') }}
        </span>
    </div>

    {{-- Summary KPI Strip --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <i class="bi bi-water fs-4 text-primary d-block mb-1"></i>
                    <div class="text-muted small fw-bold mb-1">{{ __('ports.total_ports') }}</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($summary['total_ports']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <i class="bi bi-check-circle-fill fs-4 text-success d-block mb-1"></i>
                    <div class="text-muted small fw-bold mb-1">{{ __('ports.operational') }}</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($summary['active_ports']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <i class="bi bi-x-circle-fill fs-4 text-danger d-block mb-1"></i>
                    <div class="text-muted small fw-bold mb-1">{{ __('ports.offline_inactive') }}</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($summary['inactive_ports']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0 text-center h-100" style="border-radius:12px;">
                <div class="card-body p-3">
                    <i class="bi bi-globe-americas fs-4 text-info d-block mb-1"></i>
                    <div class="text-muted small fw-bold mb-1">{{ __('ports.countries_covered') }}</div>
                    <div class="fs-3 fw-bold text-dark">{{ number_format($summary['countries_covered']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Filter Sidebar --}}
        <div class="col-lg-3">
            <div class="card shadow-sm border-0" style="border-radius:16px;">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0"><i class="bi bi-funnel text-primary me-2"></i>{{ __('ports.filter_options') }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('port-location.index') }}" method="GET">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">{{ __('ports.search_port') }}</label>
                            <input type="text" name="search" class="form-control"
                                   placeholder="{{ __('ports.search_placeholder') }}"
                                   value="{{ request('search') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">{{ __('ports.country') }}</label>
                            <select name="country_id" class="form-select">
                                <option value="">{{ __('ports.all_countries') }}</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                        {{ $country->country_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">{{ __('ports.status') }}</label>
                            <select name="status" class="form-select">
                                <option value="">{{ __('ports.all_status') }}</option>
                                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>{{ __('ports.operational') }}</option>
                                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>{{ __('ports.offline_inactive') }}</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-2"></i>{{ __('buttons.filter') }}
                            </button>
                            <a href="{{ route('port-location.index') }}" class="btn btn-light">
                                {{ __('buttons.reset') }}
                            </a>
                        </div>
                    </form>

                    <hr class="my-4">

                    {{-- Map Legend --}}
                    <div class="small fw-bold text-muted mb-2">
                        <i class="bi bi-map me-1"></i> {{ __('ports.map_legend') }}
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-success rounded-circle p-2 me-2"> </span>
                        <small>{{ __('ports.active_port') }}</small>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger rounded-circle p-2 me-2"> </span>
                        <small>{{ __('ports.inactive_port') }}</small>
                    </div>

                    <div class="text-muted small text-center pt-2 border-top">
                        <strong>{{ $ports->count() }}</strong> {{ __('ports.ports_on_map') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Map Container --}}
        <div class="col-lg-9">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-body p-0 position-relative">
                    <div id="map" style="height:650px;border-radius:16px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Leaflet CSS & JS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var map = L.map('map').setView([20, 0], 2);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 18, minZoom: 2
    }).addTo(map);

    var markers = L.markerClusterGroup({ chunkedLoading: true, maxClusterRadius: 50 });
    var portsData = @json($ports);

    var activeIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25,41], iconAnchor: [12,41], popupAnchor: [1,-34], shadowSize: [41,41]
    });
    var inactiveIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25,41], iconAnchor: [12,41], popupAnchor: [1,-34], shadowSize: [41,41]
    });

    var bounds = [];
    portsData.forEach(function(port) {
        if (port.latitude && port.longitude) {
            var lat = parseFloat(port.latitude);
            var lng = parseFloat(port.longitude);
            var marker = L.marker([lat, lng], { icon: port.status === 'Active' ? activeIcon : inactiveIcon });
            var statusBadge = port.status === 'Active'
                ? '<span style="background:#198754;color:#fff;padding:2px 8px;border-radius:4px;font-size:.75rem;">{{ __('ports.operational') }}</span>'
                : '<span style="background:#DC3545;color:#fff;padding:2px 8px;border-radius:4px;font-size:.75rem;">{{ __('ports.offline_inactive') }}</span>';
            marker.bindPopup(`
                <div style="min-width:200px;">
                    <div style="font-weight:700;font-size:1rem;margin-bottom:2px;">${port.port_name}</div>
                    <div style="color:#6c757d;font-size:.8rem;margin-bottom:8px;font-family:monospace;">${port.port_code}</div>
                    <hr style="margin:6px 0;">
                    <table style="width:100%;font-size:.82rem;">
                        <tr><td style="color:#6c757d;padding:3px 0;">{{ __('ports.country') }}</td><td style="text-align:right;font-weight:600;">${port.country ? port.country.country_name : '—'}</td></tr>
                        <tr><td style="color:#6c757d;padding:3px 0;">{{ __('ports.city') }}</td><td style="text-align:right;">${port.city || '—'}</td></tr>
                        <tr><td style="color:#6c757d;padding:5px 0 3px;">{{ __('ports.status') }}</td><td style="text-align:right;padding:5px 0 3px;">${statusBadge}</td></tr>
                    </table>
                </div>`);
            markers.addLayer(marker);
            bounds.push([lat, lng]);
        }
    });

    map.addLayer(markers);
    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [50, 50] });
    }
});
</script>
@endsection
