@extends('layouts.app')

@section('content')
@php
    use Carbon\Carbon;

    $originPort  = $shipment->originPort;
    $destPort    = $shipment->destinationPort;
    $originCtry  = $shipment->originCountry;
    $destCtry    = $shipment->destinationCountry;

    // Status badge
    $statusClass = match($shipment->shipment_status) {
        'Planning'   => 'bg-info-subtle text-info',
        'In Transit' => 'bg-primary-subtle text-primary',
        'Delivered'  => 'bg-success-subtle text-success',
        'Delayed'    => 'bg-warning-subtle text-warning',
        'Cancelled'  => 'bg-danger-subtle text-danger',
        default      => 'bg-secondary-subtle text-secondary',
    };

    // Progress percentage
    $progressPct = match($shipment->shipment_status) {
        'Planning'   => 10,
        'In Transit' => 55,
        'Delivered'  => 100,
        'Delayed'    => 40,
        'Cancelled'  => 0,
        default      => 0,
    };

    // Risk colour
    $riskLevel   = $risk['level'];
    $riskScore   = $risk['score'];
    $riskColor   = $riskLevel === 'HIGH' ? '#dc2626' : ($riskLevel === 'MEDIUM' ? '#d97706' : '#16a34a');
    $riskBgClass = $riskLevel === 'HIGH' ? 'bg-danger' : ($riskLevel === 'MEDIUM' ? 'bg-warning text-dark' : 'bg-success');

    // ETA
    $eta = $shipment->estimated_arrival?->format('d M Y') ?? '—';
    $daysLeft = null;
    if ($shipment->estimated_arrival && !in_array($shipment->shipment_status, ['Delivered','Cancelled'])) {
        $daysLeft = (int) now()->startOfDay()->diffInDays($shipment->estimated_arrival->startOfDay(), false);
    }
@endphp

{{-- Leaflet CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>
:root {
    --pri:#1d4ed8; --pri-lt:#eff6ff;
    --bdr:#e2e8f0; --muted:#64748b;
    --low:#16a34a; --med:#d97706; --hi:#dc2626;
    --r:14px;
}
.intel-card {
    background:#fff;
    border:1px solid var(--bdr);
    border-radius:var(--r);
    box-shadow:0 1px 3px rgba(0,0,0,.06);
    padding:1.25rem 1.5rem;
}
.slbl {
    font-size:.65rem;font-weight:700;
    text-transform:uppercase;letter-spacing:.09em;
    color:var(--muted);margin-bottom:.35rem;
}
/* circular gauge */
.gauge-ring {
    width:130px;height:130px;border-radius:50%;
    border:9px solid var(--bdr);
    display:flex;flex-direction:column;
    align-items:center;justify-content:center;
    margin:0 auto .75rem;
    transition:border-color .4s;
}
.gauge-ring .gval { font-size:2.4rem;font-weight:900;line-height:1; }
.gauge-ring .glbl { font-size:.55rem;font-weight:800;letter-spacing:.12em; }
/* route line on map */
#route-map { height:340px;border-radius:10px;z-index:0; }
/* timeline */
.tl-step { display:flex;align-items:flex-start;gap:.75rem;position:relative; }
.tl-step:not(:last-child)::after {
    content:'';position:absolute;left:17px;top:38px;
    width:2px;height:calc(100% - 10px);
    background:var(--bdr);
}
.tl-dot {
    width:36px;height:36px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    flex-shrink:0;font-size:.85rem;
    border:2px solid transparent;
}
.tl-dot.done  { background:#dcfce7;border-color:#16a34a;color:#16a34a; }
.tl-dot.active{ background:#dbeafe;border-color:#1d4ed8;color:#1d4ed8; }
.tl-dot.pending{ background:#f1f5f9;border-color:#cbd5e1;color:#94a3b8; }
</style>

<div class="container-fluid pb-5">

    {{-- ══ TOP INFO BAR ══════════════════════════════════════════════ --}}
    <div class="intel-card mb-4" style="border-left:4px solid var(--pri);">
        <div class="row align-items-center gy-3">

            {{-- Shipment ID & Cargo --}}
            <div class="col-md-3">
                <div class="slbl">Shipment</div>
                <div class="fw-bold fs-5 font-monospace text-primary">{{ $shipment->shipment_code }}</div>
                <div class="text-muted small mt-1">
                    <span class="badge bg-secondary-subtle text-secondary">{{ $shipment->cargo_type }}</span>
                    @if($shipment->cargo_description)
                        <span class="ms-1 small">{{ Str::limit($shipment->cargo_description, 40) }}</span>
                    @endif
                </div>
            </div>

            {{-- Route --}}
            <div class="col-md-3">
                <div class="slbl">{{ __('shipments.origin') }} → {{ __('shipments.destination') }}</div>
                <div class="fw-semibold small d-flex align-items-center gap-1 flex-wrap">
                    @if($originCtry?->flag_url)
                        <img src="{{ $originCtry->flag_url }}" width="18" style="height:12px;object-fit:cover;border-radius:2px;border:1px solid #ddd;">
                    @endif
                    {{ $originCtry?->country_name ?? '—' }}
                    <i class="bi bi-arrow-right text-muted"></i>
                    @if($destCtry?->flag_url)
                        <img src="{{ $destCtry->flag_url }}" width="18" style="height:12px;object-fit:cover;border-radius:2px;border:1px solid #ddd;">
                    @endif
                    {{ $destCtry?->country_name ?? '—' }}
                </div>
                <div class="text-muted" style="font-size:.72rem;">
                    {{ $originPort?->port_name ?? '—' }}
                    <i class="bi bi-arrow-right mx-1"></i>
                    {{ $destPort?->port_name ?? '—' }}
                </div>
            </div>

            {{-- Status & Progress --}}
            <div class="col-md-3">
                <div class="slbl">{{ __('shipments.status') }}</div>
                <span class="badge {{ $statusClass }} px-3 py-2 fs-6 mb-2">{{ $shipment->shipment_status }}</span>
                <div class="progress" style="height:6px;border-radius:99px;">
                    <div class="progress-bar {{ $riskBgClass }}" style="width:{{ $progressPct }}%"></div>
                </div>
                <div class="text-muted small mt-1">{{ $progressPct }}% complete</div>
            </div>

            {{-- ETA & Risk --}}
            <div class="col-md-3">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="slbl">ETA</div>
                        <div class="fw-bold">{{ $eta }}</div>
                        @if($daysLeft !== null)
                            <div class="small {{ $daysLeft < 0 ? 'text-danger' : 'text-muted' }}">
                                {{ $daysLeft < 0 ? abs($daysLeft).' days overdue' : $daysLeft.' days left' }}
                            </div>
                        @endif
                    </div>
                    <div class="col-6">
                        <div class="slbl">Risk Score</div>
                        <div class="fw-bold fs-4" style="color:{{ $riskColor }}">{{ $riskScore }}</div>
                        <div class="small fw-semibold" style="color:{{ $riskColor }}">{{ $riskLevel }} RISK</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-3 pt-2 border-top d-flex gap-2">
            <a href="{{ route('shipments.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> {{ __('buttons.back') }}
            </a>
            @if($distanceKm)
            <span class="badge bg-light border text-muted py-2 px-3" style="font-size:.75rem;">
                <i class="bi bi-rulers me-1"></i> ~{{ number_format($distanceKm) }} km
                @if($transitDays) &nbsp;·&nbsp; ~{{ $transitDays }} {{ __('shipments.days') }} transit @endif
            </span>
            @endif
        </div>
    </div>

    {{-- ══ MAIN 3-COLUMN LAYOUT ══════════════════════════════════════ --}}
    <div class="row g-4">

        {{-- LEFT — Route Map --}}
        <div class="col-lg-5">
            <div class="intel-card h-100 p-0 overflow-hidden">
                <div class="px-4 pt-4 pb-2">
                    <div class="fw-bold small text-uppercase" style="color:var(--pri);letter-spacing:.06em;">
                        <i class="bi bi-map me-1"></i> {{ __('shipments.shipment_route') }}
                    </div>
                </div>

                {{-- Route visual --}}
                <div class="d-flex align-items-stretch gap-0 px-4 pb-3">
                    <div class="d-flex flex-column align-items-center" style="width:24px;flex-shrink:0;">
                        <div style="width:14px;height:14px;border-radius:50%;background:var(--pri);border:3px solid #fff;box-shadow:0 0 0 2px var(--pri);margin-top:2px;"></div>
                        <div style="flex:1;width:2px;background:repeating-linear-gradient(to bottom,var(--pri) 0 6px,transparent 6px 12px);margin:4px 0;"></div>
                        <div style="width:14px;height:14px;border-radius:50%;background:#16a34a;border:3px solid #fff;box-shadow:0 0 0 2px #16a34a;margin-bottom:2px;"></div>
                    </div>
                    <div class="ms-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="fw-bold small">{{ $originPort?->port_name ?? '—' }}</div>
                            <div class="text-muted" style="font-size:.72rem;">
                                <span class="font-monospace">{{ $originPort?->port_code }}</span>
                                @if($originCtry?->flag_url)
                                    <img src="{{ $originCtry->flag_url }}" width="16" class="ms-1" style="height:11px;object-fit:cover;border-radius:2px;">
                                @endif
                                {{ $originCtry?->country_name }}
                            </div>
                        </div>
                        <div class="my-2 text-muted" style="font-size:.7rem;">
                            @if($distanceKm) ~{{ number_format($distanceKm) }} km · ~{{ $transitDays }} days @endif
                        </div>
                        <div>
                            <div class="fw-bold small">{{ $destPort?->port_name ?? '—' }}</div>
                            <div class="text-muted" style="font-size:.72rem;">
                                <span class="font-monospace">{{ $destPort?->port_code }}</span>
                                @if($destCtry?->flag_url)
                                    <img src="{{ $destCtry->flag_url }}" width="16" class="ms-1" style="height:11px;object-fit:cover;border-radius:2px;">
                                @endif
                                {{ $destCtry?->country_name }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Leaflet Map --}}
                <div id="route-map"></div>

                {{-- Timeline --}}
                <div class="px-4 py-3 border-top">
                    <div class="slbl mb-3">Shipment Timeline</div>
                    @php
                        $steps = [
                            ['label' => 'Created',   'date' => $shipment->created_at,       'status' => 'done'],
                            ['label' => 'Departure', 'date' => $shipment->departure_date,   'status' => in_array($shipment->shipment_status, ['In Transit','Delivered','Delayed']) ? 'done' : ($shipment->shipment_status === 'Planning' ? 'active' : 'pending')],
                            ['label' => $shipment->shipment_status === 'Delayed' ? 'Delayed' : 'In Transit',
                             'date'  => null,
                             'status'=> in_array($shipment->shipment_status, ['In Transit','Delayed']) ? 'active' : ($shipment->shipment_status === 'Delivered' ? 'done' : 'pending')],
                            ['label' => 'Arrival',   'date' => $shipment->estimated_arrival,'status' => $shipment->shipment_status === 'Delivered' ? 'done' : 'pending'],
                        ];
                    @endphp
                    <div class="d-flex flex-column gap-3">
                        @foreach($steps as $step)
                        <div class="tl-step">
                            <div class="tl-dot {{ $step['status'] }}">
                                @if($step['status'] === 'done')
                                    <i class="bi bi-check-lg"></i>
                                @elseif($step['status'] === 'active')
                                    <i class="bi bi-broadcast"></i>
                                @else
                                    <i class="bi bi-circle"></i>
                                @endif
                            </div>
                            <div>
                                <div class="fw-semibold small">{{ $step['label'] }}</div>
                                @if($step['date'])
                                    <div class="text-muted" style="font-size:.7rem;">
                                        {{ $step['date'] instanceof \Carbon\Carbon ? $step['date']->format('d M Y') : \Carbon\Carbon::parse($step['date'])->format('d M Y') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- MIDDLE — Risk Breakdown --}}
        <div class="col-lg-4">
            <div class="intel-card h-100">
                <div class="fw-bold small text-uppercase mb-3" style="color:var(--pri);letter-spacing:.06em;">
                    <i class="bi bi-shield-exclamation me-1"></i> Risk Analysis
                </div>

                @php
                    $bars = [
                        ['label'=>'Weather Risk',  'val'=>$risk['weatherScore'],  'max'=>25, 'icon'=>'bi-cloud-lightning-rain', 'color'=>'#0ea5e9'],
                        ['label'=>'Currency Risk', 'val'=>$risk['currencyScore'], 'max'=>25, 'icon'=>'bi-currency-exchange',    'color'=>'#f59e0b'],
                        ['label'=>'News Risk',     'val'=>$risk['newsScore'],     'max'=>25, 'icon'=>'bi-newspaper',            'color'=>'#8b5cf6'],
                        ['label'=>'Port Risk',     'val'=>$risk['portScore'],     'max'=>25, 'icon'=>'bi-water',                'color'=>'#ef4444'],
                    ];
                @endphp

                <div class="d-flex flex-column gap-4 mb-4">
                    @foreach($bars as $bar)
                    <div>
                        <div class="d-flex justify-content-between align-items-end mb-1">
                            <span style="font-size:.82rem;font-weight:600;">
                                <i class="bi {{ $bar['icon'] }} me-1" style="color:{{ $bar['color'] }}"></i>{{ $bar['label'] }}
                            </span>
                            <span style="font-size:.78rem;font-weight:700;">{{ $bar['val'] }}/{{ $bar['max'] }}</span>
                        </div>
                        <div style="height:8px;background:#f1f5f9;border-radius:99px;overflow:hidden;">
                            <div style="height:100%;width:{{ ($bar['max'] > 0) ? round(($bar['val']/$bar['max'])*100) : 0 }}%;background:{{ $bar['color'] }};border-radius:99px;transition:width .5s;"></div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Risk Factors --}}
                @if(count($risk['factors']))
                <div class="slbl mb-2">Active Risk Factors</div>
                <div class="d-flex flex-column gap-2">
                    @foreach($risk['factors'] as $f)
                    <div class="d-flex align-items-start gap-2" style="font-size:.82rem;">
                        <i class="bi {{ $f['level']==='high' ? 'bi-exclamation-circle text-danger' : 'bi-exclamation-triangle text-warning' }} mt-1 flex-shrink-0"></i>
                        <span>{{ $f['label'] }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-success small"><i class="bi bi-check-circle me-1"></i>No significant risk factors detected.</div>
                @endif

                {{-- Weather detail --}}
                <hr class="my-3">
                <div class="slbl mb-2">Current Weather</div>
                @php
                    $originW = $risk['originWeather'];
                    $destW   = $risk['destWeather'];
                @endphp
                <div class="row g-2">
                    <div class="col-6">
                        <div class="border rounded-2 p-2" style="font-size:.78rem;background:#f8fafc;">
                            <div class="text-muted" style="font-size:.63rem;font-weight:700;text-transform:uppercase;">Origin</div>
                            @if($originW)
                                <div class="fw-semibold">{{ $originW->weather_condition }}</div>
                                <div class="text-muted">{{ $originW->temperature }}°C &nbsp; 💧{{ $originW->humidity }}%</div>
                                <div class="text-muted">💨 {{ $originW->wind_speed }} kph</div>
                            @else
                                <div class="text-muted">No data</div>
                            @endif
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded-2 p-2" style="font-size:.78rem;background:#f8fafc;">
                            <div class="text-muted" style="font-size:.63rem;font-weight:700;text-transform:uppercase;">Destination</div>
                            @if($destW)
                                <div class="fw-semibold">{{ $destW->weather_condition }}</div>
                                <div class="text-muted">{{ $destW->temperature }}°C &nbsp; 💧{{ $destW->humidity }}%</div>
                                <div class="text-muted">💨 {{ $destW->wind_speed }} kph</div>
                            @else
                                <div class="text-muted">No data</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT — Risk Gauge + AI Recommendation --}}
        <div class="col-lg-3">
            <div class="intel-card mb-4">
                <div class="fw-bold small text-uppercase mb-3" style="color:var(--pri);letter-spacing:.06em;">
                    <i class="bi bi-speedometer2 me-1"></i> Risk Score Engine
                </div>
                <div class="gauge-ring" style="border-color:{{ $riskColor }};">
                    <div class="gval" style="color:{{ $riskColor }}">{{ $riskScore }}</div>
                    <div class="glbl" style="color:{{ $riskColor }}">{{ $riskLevel }}</div>
                </div>
                <div class="text-center">
                    <span class="badge {{ $riskBgClass }} px-3 py-2">{{ $riskLevel }} RISK</span>
                </div>
                <div class="d-flex justify-content-between mt-3 pt-2 border-top" style="font-size:.7rem;color:var(--muted);">
                    <span style="color:var(--low);">● LOW</span>
                    <span style="color:var(--med);">● MEDIUM</span>
                    <span style="color:var(--hi);">● HIGH</span>
                </div>
            </div>

            {{-- Currency --}}
            <div class="intel-card mb-4">
                <div class="fw-bold small text-uppercase mb-2" style="color:var(--pri);letter-spacing:.06em;">
                    <i class="bi bi-currency-exchange me-1"></i> Currency
                </div>
                @php $oRate = $risk['originRate']; $dRate = $risk['destRate']; @endphp
                <div class="row g-2" style="font-size:.78rem;">
                    <div class="col-6">
                        <div class="slbl">Origin</div>
                        <div class="fw-semibold">{{ $oRate?->target_currency ?? $originCtry?->currency_code ?? '—' }}</div>
                        @if($oRate) <div class="text-muted font-monospace">{{ number_format($oRate->exchange_rate,4) }}</div> @endif
                    </div>
                    <div class="col-6">
                        <div class="slbl">Destination</div>
                        <div class="fw-semibold">{{ $dRate?->target_currency ?? $destCtry?->currency_code ?? '—' }}</div>
                        @if($dRate) <div class="text-muted font-monospace">{{ number_format($dRate->exchange_rate,4) }}</div> @endif
                    </div>
                </div>
            </div>

            {{-- AI Recommendation --}}
            <div class="intel-card" style="border-left:4px solid {{ $riskColor }};">
                <div class="fw-bold small text-uppercase mb-2" style="color:var(--pri);letter-spacing:.06em;">
                    <i class="bi bi-lightbulb me-1 text-warning"></i> AI Recommendation
                </div>
                <p class="mb-3 small fw-semibold">{{ $risk['action'] }}</p>

                @if(count($risk['news']) > 0)
                <div class="slbl mb-2">Related Intelligence</div>
                @foreach($risk['news']->take(3) as $n)
                @php
                    $sc = $n->sentiment === 'positive' ? 'text-success' : ($n->sentiment === 'negative' ? 'text-danger' : 'text-secondary');
                @endphp
                <div class="mb-2 pb-2 border-bottom" style="font-size:.74rem;">
                    <div class="fw-semibold {{ $sc }}">{{ Str::limit($n->title, 60) }}</div>
                    <div class="text-muted">{{ $n->source }} · {{ $n->published_at?->format('d M Y') }}</div>
                </div>
                @endforeach
                @endif
            </div>
        </div>

    </div>{{-- end 3-col row --}}
</div>{{-- end container-fluid --}}
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Port coordinates from DB
    const originLat  = {{ $originPort?->latitude  ?? 'null' }};
    const originLng  = {{ $originPort?->longitude ?? 'null' }};
    const destLat    = {{ $destPort?->latitude    ?? 'null' }};
    const destLng    = {{ $destPort?->longitude   ?? 'null' }};

    const originName = @json($originPort?->port_name ?? '—');
    const destName   = @json($destPort?->port_name   ?? '—');
    const originCode = @json($originPort?->port_code ?? '');
    const destCode   = @json($destPort?->port_code   ?? '');
    const originCtry = @json($originCtry?->country_name ?? '—');
    const destCtry   = @json($destCtry?->country_name   ?? '—');
    const riskColor  = @json($riskColor);

    // Default centre
    let centre = [20, 0];
    let zoom   = 2;

    if (originLat && destLat) {
        centre = [(originLat + destLat) / 2, (originLng + destLng) / 2];
    } else if (originLat) {
        centre = [originLat, originLng]; zoom = 5;
    } else if (destLat) {
        centre = [destLat, destLng]; zoom = 5;
    }

    const map = L.map('route-map', { zoomControl: true }).setView(centre, zoom);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Custom icons
    function makeIcon(color) {
        return L.divIcon({
            html: `<div style="width:18px;height:18px;border-radius:50%;background:${color};border:3px solid #fff;box-shadow:0 0 0 2px ${color},0 2px 6px rgba(0,0,0,.3);"></div>`,
            className: 'leaflet-div-icon',
            iconSize: [18, 18],
            iconAnchor: [9, 9]
        });
    }

    const bounds = [];

    if (originLat && originLng) {
        const m = L.marker([originLat, originLng], { icon: makeIcon('#1d4ed8') })
            .addTo(map)
            .bindPopup(`<div style="font-size:.82rem;min-width:160px;">
                <div style="font-weight:700;">${originName}</div>
                <div style="color:#6c757d;font-family:monospace;font-size:.75rem;">${originCode}</div>
                <div style="color:#6c757d;font-size:.74rem;">${originCtry}</div>
                <div style="margin-top:6px;"><span style="background:#1d4ed8;color:#fff;padding:2px 8px;border-radius:4px;font-size:.72rem;">Origin</span></div>
            </div>`);
        bounds.push([originLat, originLng]);
    }

    if (destLat && destLng) {
        const m = L.marker([destLat, destLng], { icon: makeIcon('#16a34a') })
            .addTo(map)
            .bindPopup(`<div style="font-size:.82rem;min-width:160px;">
                <div style="font-weight:700;">${destName}</div>
                <div style="color:#6c757d;font-family:monospace;font-size:.75rem;">${destCode}</div>
                <div style="color:#6c757d;font-size:.74rem;">${destCtry}</div>
                <div style="margin-top:6px;"><span style="background:#16a34a;color:#fff;padding:2px 8px;border-radius:4px;font-size:.72rem;">Destination</span></div>
            </div>`);
        bounds.push([destLat, destLng]);
    }

    // Blue animated route polyline
    if (originLat && destLat) {
        const routeLine = L.polyline(
            [[originLat, originLng], [destLat, destLng]],
            { color: '#1d4ed8', weight: 3, opacity: 0.75, dashArray: '8 6' }
        ).addTo(map);

        // Fit both markers with padding
        map.fitBounds(L.latLngBounds(bounds), { padding: [40, 40], maxZoom: 8 });

        // Animate dash offset for moving route effect
        let offset = 0;
        function animateDash() {
            offset = (offset + 1) % 14;
            routeLine.getElement()?.querySelectorAll('path')
                .forEach(p => p.style.strokeDashoffset = -offset);
            requestAnimationFrame(animateDash);
        }
        setTimeout(animateDash, 500);
    } else if (bounds.length === 1) {
        map.setView(bounds[0], 5);
    }

    // Fix blank tile render
    setTimeout(() => map.invalidateSize(), 300);
});
</script>
@endsection
