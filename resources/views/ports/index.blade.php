@extends('layouts.app')

@section('content')
<div class="container-fluid pb-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="m-0"><i class="bi bi-water me-2 text-primary"></i>{{ __('ports.title') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('ports.subtitle') }}</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">
            <i class="bi bi-shield-check me-1"></i> {{ __('app.read_only') }}
        </span>
    </div>

    {{-- Summary Cards --}}
    @php
        $totalActive   = \App\Models\Port::where('status','Active')->count();
        $totalInactive = \App\Models\Port::where('status','Inactive')->count();
        $totalPorts    = \App\Models\Port::count();
        $countryCoverage = \App\Models\Port::distinct('country_id')->count('country_id');
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-water text-primary fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold">{{ __('ports.total_ports') }}</div>
                        <div class="fw-bold fs-3">{{ $totalPorts }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold">{{ __('ports.operational') }}</div>
                        <div class="fw-bold fs-3">{{ $totalActive }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="rounded-circle bg-danger-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-x-circle-fill text-danger fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold">{{ __('ports.offline_inactive') }}</div>
                        <div class="fw-bold fs-3">{{ $totalInactive }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <div class="rounded-circle bg-info-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-globe-americas text-info fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold">{{ __('ports.countries_covered') }}</div>
                        <div class="fw-bold fs-3">{{ $countryCoverage }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Layout: Filter Sidebar + Map --}}
    <div class="row g-4 mb-4">

        {{-- Filter Sidebar --}}
        <div class="col-lg-3">
            <div class="card shadow-sm border-0" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0"><i class="bi bi-funnel text-primary me-2"></i>{{ __('ports.filter_options') }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('ports.index') }}" method="GET">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">{{ __('ports.search_port') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control border-start-0"
                                       placeholder="{{ __('ports.search_placeholder') }}" value="{{ request('search') }}">
                            </div>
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
                                <i class="bi bi-search me-2"></i> {{ __('buttons.filter') }}
                            </button>
                            <a href="{{ route('ports.index') }}" class="btn btn-light">
                                <i class="bi bi-x-lg me-1"></i> {{ __('buttons.reset') }}
                            </a>
                        </div>
                    </form>

                    <hr class="my-4">

                    {{-- Map Legend --}}
                    <div class="small fw-bold text-muted mb-2"><i class="bi bi-map me-1"></i> {{ __('ports.map_legend') }}</div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-success rounded-circle p-2 me-2"> </span>
                        <small>{{ __('ports.active_port') }}</small>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger rounded-circle p-2 me-2"> </span>
                        <small>{{ __('ports.inactive_port') }}</small>
                    </div>

                    <div class="text-muted small text-center pt-2 border-top">
                        {{ __('app.showing', ['from' => $mapPorts['ports']->count(), 'to' => '', 'total' => '']) }}
                        <strong>{{ $mapPorts['ports']->count() }}</strong> {{ __('ports.ports_on_map') }}
                        <div class="mt-1">(<strong>{{ $ports->total() }}</strong> {{ __('ports.total_in_table') }})</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Interactive Port Map --}}
        <div class="col-lg-9">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 16px;">
                <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-geo-alt-fill text-danger me-2"></i>{{ __('ports.interactive_map') }}
                        </h6>
                        <small class="text-muted">{{ __('ports.click_marker') }}</small>
                    </div>
                </div>
                <div class="card-body p-0 position-relative">
                    {{-- Leaflet Map --}}
                    <div id="port-map" style="height: 580px; border-radius: 0 0 16px 16px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Port Intelligence Table --}}
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2 text-primary"></i>{{ __('ports.port_directory') }}</h6>
                <small class="text-muted">
                    {{ __('ports.showing', ['from' => $ports->firstItem(), 'to' => $ports->lastItem(), 'total' => $ports->total()]) }}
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
                                <a href="?sort_by=port_code&sort_dir={{ request('sort_dir') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&country_id={{ request('country_id') }}&status={{ request('status') }}" class="text-decoration-none text-dark">
                                    {{ __('ports.un_locode') }} {!! request('sort_by') == 'port_code' ? (request('sort_dir') == 'asc' ? '<i class="bi bi-caret-up-fill"></i>' : '<i class="bi bi-caret-down-fill"></i>') : '' !!}
                                </a>
                            </th>
                            <th>
                                <a href="?sort_by=port_name&sort_dir={{ request('sort_dir') == 'asc' ? 'desc' : 'asc' }}&search={{ request('search') }}&country_id={{ request('country_id') }}&status={{ request('status') }}" class="text-decoration-none text-dark">
                                    {{ __('ports.port_name') }} {!! request('sort_by') == 'port_name' ? (request('sort_dir') == 'asc' ? '<i class="bi bi-caret-up-fill"></i>' : '<i class="bi bi-caret-down-fill"></i>') : '' !!}
                                </a>
                            </th>
                            <th>{{ __('ports.country') }}</th>
                            <th>{{ __('ports.city') }}</th>
                            <th>{{ __('ports.coordinates') }}</th>
                            <th>{{ __('ports.status') }}</th>
                            <th class="pe-4 text-center">{{ __('ports.details') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ports as $index => $port)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $ports->firstItem() + $index }}</td>
                            <td class="fw-bold font-monospace text-primary">{{ $port->port_code }}</td>
                            <td class="fw-semibold">{{ $port->port_name }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($port->country && $port->country->flag_url)
                                        <img src="{{ $port->country->flag_url }}" width="20" alt=""
                                             style="border:1px solid #e5e7eb;border-radius:2px;height:14px;object-fit:cover;">
                                    @endif
                                    <span>{{ $port->country->country_name ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="text-muted">{{ $port->city ?? '—' }}</td>
                            <td>
                                <small class="text-muted font-monospace">
                                    {{ $port->latitude ? number_format($port->latitude, 4) : '—' }},
                                    {{ $port->longitude ? number_format($port->longitude, 4) : '—' }}
                                </small>
                            </td>
                            <td>
                                @if($port->status == 'Active')
                                    <span class="badge bg-success-subtle text-success">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i> {{ __('ports.operational') }}
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i> {{ __('ports.offline_inactive') }}
                                    </span>
                                @endif
                            </td>
                            <td class="pe-4 text-center">
                                {{-- Button now focuses the map marker instead of opening a detail page --}}
                                @if($port->latitude && $port->longitude)
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary btn-view-port"
                                        data-port-id="{{ $port->id }}"
                                        data-lat="{{ $port->latitude }}"
                                        data-lng="{{ $port->longitude }}"
                                        data-name="{{ $port->port_name }}"
                                        data-code="{{ $port->port_code }}"
                                        data-country="{{ $port->country->country_name ?? '—' }}"
                                        data-city="{{ $port->city ?? '—' }}"
                                        data-status="{{ $port->status }}"
                                        data-coords="{{ $port->latitude ? number_format($port->latitude,4) : '—' }}, {{ $port->longitude ? number_format($port->longitude,4) : '—' }}"
                                        title="{{ __('ports.port_name') }}: {{ $port->port_name }}">
                                    <i class="bi bi-geo-alt-fill me-1"></i> {{ __('buttons.view') }}
                                </button>
                                @else
                                <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                        title="No coordinates available">
                                    <i class="bi bi-eye me-1"></i> {{ __('buttons.view') }}
                                </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-water fs-2 d-block mb-2"></i>
                                {{ __('messages.no_ports') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top p-4" style="border-radius:0 0 16px 16px;">
            {{ $ports->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection

{{-- Leaflet CSS & JS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    // ── Map initialisation ──────────────────────────────────────────────
    var map = L.map('port-map').setView([20, 0], 2);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18,
        minZoom: 2
    }).addTo(map);

    var markerCluster = L.markerClusterGroup({
        chunkedLoading: true,
        maxClusterRadius: 50
    });

    var portsData = @json($mapPorts['ports']);

    var activeIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize:    [25, 41],
        iconAnchor:  [12, 41],
        popupAnchor: [1, -34],
        shadowSize:  [41, 41]
    });

    var inactiveIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize:    [25, 41],
        iconAnchor:  [12, 41],
        popupAnchor: [1, -34],
        shadowSize:  [41, 41]
    });

    var bounds = [];

    // ── KEY: store marker references keyed by port id ───────────────────
    var portMarkers = {};

    portsData.forEach(function (port) {
        if (port.latitude && port.longitude) {
            var lat = parseFloat(port.latitude);
            var lng = parseFloat(port.longitude);

            var icon   = (port.status === 'Active') ? activeIcon : inactiveIcon;
            var marker = L.marker([lat, lng], { icon: icon });

            var statusBadge = port.status === 'Active'
                ? '<span style="background:#198754;color:#fff;padding:2px 8px;border-radius:4px;font-size:.75rem;">{{ __('ports.operational') }}</span>'
                : '<span style="background:#DC3545;color:#fff;padding:2px 8px;border-radius:4px;font-size:.75rem;">{{ __('ports.offline_inactive') }}</span>';

            var coordStr = lat.toFixed(4) + ', ' + lng.toFixed(4);

            var popupHtml = `
                <div style="min-width:240px; font-family: system-ui, sans-serif;">
                    <div style="font-weight:700; font-size:1rem; margin-bottom:2px;">${port.port_name}</div>
                    <div style="color:#6c757d; font-size:.8rem; margin-bottom:8px; font-family:monospace;">${port.port_code}</div>
                    <hr style="margin:6px 0;">
                    <table style="width:100%; font-size:.82rem; border-collapse:collapse;">
                        <tr>
                            <td style="color:#6c757d; padding:3px 0;">{{ __('ports.country') }}</td>
                            <td style="text-align:right; font-weight:600; padding:3px 0;">
                                ${port.country ? port.country.country_name : '—'}
                            </td>
                        </tr>
                        <tr>
                            <td style="color:#6c757d; padding:3px 0;">{{ __('ports.city') }}</td>
                            <td style="text-align:right; font-weight:600; padding:3px 0;">${port.city || '—'}</td>
                        </tr>
                        <tr>
                            <td style="color:#6c757d; padding:3px 0;">{{ __('ports.coordinates') }}</td>
                            <td style="text-align:right; font-family:monospace; padding:3px 0;">${coordStr}</td>
                        </tr>
                        <tr>
                            <td style="color:#6c757d; padding:5px 0 3px;">{{ __('ports.status') }}</td>
                            <td style="text-align:right; padding:5px 0 3px;">${statusBadge}</td>
                        </tr>
                    </table>
                </div>`;

            marker.bindPopup(popupHtml, { maxWidth: 300 });
            markerCluster.addLayer(marker);
            bounds.push([lat, lng]);

            // Store reference so the "View" button can find this marker by port id
            portMarkers[port.id] = marker;
        }
    });

    map.addLayer(markerCluster);

    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [40, 40] });
    }

    // ── "View" button → fly to marker on the map ────────────────────────
    document.querySelectorAll('.btn-view-port').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var portId = parseInt(this.dataset.portId);
            var lat    = parseFloat(this.dataset.lat);
            var lng    = parseFloat(this.dataset.lng);

            if (isNaN(lat) || isNaN(lng)) return;

            var mapEl = document.getElementById('port-map');

            // 1. Smooth scroll to the map
            if (mapEl) {
                mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            // 2. Look up the stored marker
            var marker = portMarkers[portId];

            if (marker) {
                // 3. zoomToShowLayer breaks the marker out of any cluster,
                //    then the callback fires flyTo + openPopup
                markerCluster.zoomToShowLayer(marker, function () {
                    // flyTo with animation for smooth pan+zoom
                    map.flyTo([lat, lng], 13, {
                        animate: true,
                        duration: 1.2  // seconds
                    });

                    // Short delay so flyTo animation starts before popup opens
                    setTimeout(function () {
                        marker.openPopup();
                    }, 400);
                });
            } else {
                // Fallback: if marker not in portMarkers (e.g. not in current map data),
                // just fly to the coordinates from data attributes
                map.flyTo([lat, lng], 13, { animate: true, duration: 1.2 });
            }
        });
    });

    // Fix Leaflet blank-tile render after page layout settles
    setTimeout(function () { map.invalidateSize(); }, 400);
});
</script>
@endsection
