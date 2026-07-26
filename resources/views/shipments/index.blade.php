@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="m-0"><i class="bi bi-box-seam me-2 text-primary"></i>{{ __('shipments.title') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('shipments.subtitle') }}</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">
            <i class="bi bi-broadcast me-1"></i> {{ __('app.live_tracking') }}
        </span>
    </div>

    {{-- Flash: planning success --}}
    @if(session('planning_success'))
    <div class="alert alert-success border-0 shadow-sm mb-4 d-flex align-items-center gap-3" style="border-radius:12px;">
        <i class="bi bi-check-circle-fill fs-4 flex-shrink-0 text-success"></i>
        <div>
            <strong>{{ __('shipments.planning_title') }}</strong> —
            {{ __('shipments.planning_saved') }}
            <strong class="font-monospace ms-1">{{ session('planning_success') }}</strong>
        </div>
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════════════════
         SHIPMENT PLANNING CARD
    ════════════════════════════════════════════════════════════ --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius:16px;border-left:4px solid var(--bs-primary)!important;">
        <div class="card-header bg-white border-bottom px-4 py-3" style="border-radius:16px 16px 0 0;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-map me-2 text-primary"></i>{{ __('shipments.planning_title') }}
                    </h5>
                    <p class="mb-0 text-muted small mt-1">{{ __('shipments.planning_subtitle') }}</p>
                </div>
                <button class="btn btn-sm btn-outline-secondary" type="button"
                        data-bs-toggle="collapse" data-bs-target="#planningForm" aria-expanded="true">
                    <i class="bi bi-chevron-up" id="planning-chevron"></i>
                </button>
            </div>
        </div>

        <div class="collapse show" id="planningForm">
            <div class="card-body p-4">
                {{-- Standard POST form — saves as shipment record --}}
                <form action="{{ route('shipments.plan.generate') }}" method="POST" autocomplete="off">
                    @csrf
                    @if($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="row g-3">

                        {{-- Origin Country --}}
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-geo-alt me-1 text-primary"></i>{{ __('shipments.origin_country') }} <span class="text-danger">*</span>
                            </label>
                            <select id="origin_country_id" name="origin_country_id"
                                    class="form-select @error('origin_country_id') is-invalid @enderror" required>
                                <option value="">{{ __('shipments.select_country') }}</option>
                                @foreach($countries as $c)
                                    <option value="{{ $c->id }}" {{ old('origin_country_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->country_name }} ({{ $c->iso2_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Origin Port --}}
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-water me-1 text-primary"></i>{{ __('shipments.origin_port') }} <span class="text-danger">*</span>
                            </label>
                            <select id="origin_port_id" name="origin_port_id"
                                    class="form-select @error('origin_port_id') is-invalid @enderror" required disabled>
                                <option value="">{{ __('shipments.select_port_first') }}</option>
                            </select>
                        </div>

                        {{-- Destination Country --}}
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-geo-alt-fill me-1 text-success"></i>{{ __('shipments.dest_country') }} <span class="text-danger">*</span>
                            </label>
                            <select id="dest_country_id" name="destination_country_id"
                                    class="form-select @error('destination_country_id') is-invalid @enderror" required>
                                <option value="">{{ __('shipments.select_country') }}</option>
                                @foreach($countries as $c)
                                    <option value="{{ $c->id }}" {{ old('destination_country_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->country_name }} ({{ $c->iso2_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Destination Port --}}
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-water me-1 text-success"></i>{{ __('shipments.dest_port') }} <span class="text-danger">*</span>
                            </label>
                            <select id="dest_port_id" name="destination_port_id"
                                    class="form-select @error('destination_port_id') is-invalid @enderror" required disabled>
                                <option value="">{{ __('shipments.select_port_first') }}</option>
                            </select>
                        </div>

                        {{-- Cargo Type --}}
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-box-seam me-1"></i>{{ __('shipments.cargo_type') }} <span class="text-danger">*</span>
                            </label>
                            <select name="cargo_type" class="form-select @error('cargo_type') is-invalid @enderror" required>
                                <option value="">—</option>
                                @foreach(['Container','Bulk Cargo','Liquid Cargo','Hazardous Material','General Cargo','Perishable Goods','Refrigerated','Ro-Ro'] as $ct)
                                    <option value="{{ $ct }}" {{ old('cargo_type') == $ct ? 'selected' : '' }}>{{ $ct }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Cargo Weight --}}
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-speedometer me-1"></i>{{ __('shipments.cargo_weight') }}
                            </label>
                            <div class="input-group">
                                <input type="number" name="cargo_weight" class="form-control"
                                       min="0" step="0.01" placeholder="0"
                                       value="{{ old('cargo_weight') }}">
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>

                        {{-- Departure Date --}}
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-calendar3 me-1"></i>{{ __('shipments.departure_date') }}
                            </label>
                            <input type="date" name="departure_date" class="form-control"
                                   min="{{ now()->format('Y-m-d') }}"
                                   value="{{ old('departure_date', now()->addDays(3)->format('Y-m-d')) }}">
                        </div>

                        {{-- Priority --}}
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-lightning-charge me-1"></i>{{ __('shipments.priority') }}
                            </label>
                            <select name="priority" class="form-select">
                                <option value="Normal"  {{ old('priority','Normal') == 'Normal'  ? 'selected' : '' }}>{{ __('shipments.priority_normal') }}</option>
                                <option value="High"    {{ old('priority') == 'High'    ? 'selected' : '' }}>{{ __('shipments.priority_high') }}</option>
                                <option value="Urgent"  {{ old('priority') == 'Urgent'  ? 'selected' : '' }}>{{ __('shipments.priority_urgent') }}</option>
                            </select>
                        </div>

                        {{-- Notes --}}
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-semibold">
                                <i class="bi bi-pencil me-1"></i>{{ __('shipments.notes') }}
                            </label>
                            <input type="text" name="notes" class="form-control"
                                   placeholder="{{ __('shipments.notes_placeholder') }}"
                                   value="{{ old('notes') }}">
                        </div>

                        {{-- Submit --}}
                        <div class="col-12 pt-1">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-plus-circle me-2"></i>{{ __('shipments.generate_btn') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>{{-- end planning card --}}

    {{-- Status Summary Cards --}}
    @php
        use App\Models\Shipment;
        $inTransit = Shipment::where('shipment_status','In Transit')->count();
        $delivered = Shipment::where('shipment_status','Delivered')->count();
        $delayed   = Shipment::where('shipment_status','Delayed')->count();
        $planning  = Shipment::where('shipment_status','Planning')->count();
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-truck text-primary fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('shipments.in_transit') }}</div>
                        <div class="fw-bold fs-4">{{ $inTransit }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-check-circle text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('shipments.delivered') }}</div>
                        <div class="fw-bold fs-4">{{ $delivered }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-clock-history text-warning fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('shipments.delayed') }}</div>
                        <div class="fw-bold fs-4">{{ $delayed }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-info-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-calendar-check text-info fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('shipments.planning') }}</div>
                        <div class="fw-bold fs-4">{{ $planning }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delay Alert --}}
    @if($delayed > 0)
    <div class="alert alert-warning border-0 shadow-sm mb-4 d-flex align-items-center gap-3" style="border-radius:12px;">
        <i class="bi bi-exclamation-triangle-fill fs-4 flex-shrink-0"></i>
        <div>
            <strong>{{ __('shipments.delay_alert') }}</strong>
            {{ __('shipments.delay_message', ['count' => $delayed]) }}
        </div>
    </div>
    @endif

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius:16px;">
        <div class="card-body p-4">
            <form action="{{ route('shipments.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-semibold">{{ __('shipments.search_shipment') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0"
                               placeholder="{{ __('shipments.search_placeholder') }}"
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-semibold">{{ __('shipments.status') }}</label>
                    <select name="shipment_status" class="form-select">
                        <option value="">{{ __('shipments.all_statuses') }}</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('shipment_status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-semibold">{{ __('shipments.origin_country') }}</label>
                    <select name="origin_country_id" class="form-select">
                        <option value="">{{ __('shipments.all_origins') }}</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" {{ request('origin_country_id') == $country->id ? 'selected' : '' }}>
                                {{ $country->country_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i> {{ __('buttons.filter') }}
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary w-100" title="{{ __('buttons.reset') }}">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Shipment Table --}}
    <div class="card shadow-sm border-0" style="border-radius:16px;">
        <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2 text-primary"></i>{{ __('shipments.registry') }}</h6>
                <small class="text-muted">{{ __('shipments.total_shipments', ['total' => $shipments->total()]) }}</small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>{{ __('shipments.code') }}</th>
                            <th>{{ __('shipments.origin') }}</th>
                            <th>{{ __('shipments.destination') }}</th>
                            <th>{{ __('shipments.cargo_type') }}</th>
                            <th>{{ __('shipments.departure') }}</th>
                            <th>{{ __('shipments.est_arrival') }}</th>
                            <th>{{ __('shipments.status') }}</th>
                            <th class="pe-4 text-center">Track</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $index => $shipment)
                        @php
                            $badgeClass = match($shipment->shipment_status) {
                                'Planning'   => 'bg-info-subtle text-info',
                                'In Transit' => 'bg-primary-subtle text-primary',
                                'Delivered'  => 'bg-success-subtle text-success',
                                'Delayed'    => 'bg-warning-subtle text-warning',
                                'Cancelled'  => 'bg-danger-subtle text-danger',
                                default      => 'bg-secondary-subtle text-secondary',
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted small">{{ $shipments->firstItem() + $index }}</td>
                            <td class="fw-bold font-monospace text-primary">{{ $shipment->shipment_code }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $shipment->originPort->port_name ?? '—' }}</div>
                                <small class="text-muted">{{ $shipment->originCountry->country_name ?? '—' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $shipment->destinationPort->port_name ?? '—' }}</div>
                                <small class="text-muted">{{ $shipment->destinationCountry->country_name ?? '—' }}</small>
                            </td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ $shipment->cargo_type }}</span></td>
                            <td class="text-muted small">{{ $shipment->departure_date?->format('d M Y') }}</td>
                            <td class="text-muted small">{{ $shipment->estimated_arrival?->format('d M Y') }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $shipment->shipment_status }}</span></td>
                            <td class="pe-4 text-center">
                                <a href="{{ route('shipments.show', $shipment->id) }}"
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i> {{ __('buttons.track') }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                {{ __('messages.no_shipments') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top p-4" style="border-radius:0 0 16px 16px;">
            {{ $shipments->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>{{-- end .container-fluid --}}
@endsection

@section('scripts')
<script>
(function () {
    'use strict';

    const PORTS_URL = '{{ route('shipments.plan.ports', ':id') }}'.replace(':id','');

    // Collapse chevron toggle
    const collapseEl = document.getElementById('planningForm');
    const chevron    = document.getElementById('planning-chevron');
    if (collapseEl) {
        collapseEl.addEventListener('show.bs.collapse', () => chevron.className = 'bi bi-chevron-up');
        collapseEl.addEventListener('hide.bs.collapse', () => chevron.className = 'bi bi-chevron-down');
    }

    function loadPorts(countryId, targetSel, oldValue) {
        targetSel.innerHTML = '<option value="">{{ __('shipments.select_port_first') }}</option>';
        targetSel.disabled  = true;
        if (!countryId) return;

        fetch(PORTS_URL + countryId)
            .then(r => r.json())
            .then(ports => {
                targetSel.innerHTML = '<option value="">{{ __('shipments.select_port') }}</option>';
                ports.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.port_name + ' (' + p.port_code + ')' + (p.status !== 'Active' ? ' ⚠' : '');
                    if (oldValue && String(p.id) === String(oldValue)) opt.selected = true;
                    targetSel.appendChild(opt);
                });
                targetSel.disabled = false;
            });
    }

    const originCountrySel = document.getElementById('origin_country_id');
    const originPortSel    = document.getElementById('origin_port_id');
    const destCountrySel   = document.getElementById('dest_country_id');
    const destPortSel      = document.getElementById('dest_port_id');

    originCountrySel?.addEventListener('change', () => loadPorts(originCountrySel.value, originPortSel, null));
    destCountrySel?.addEventListener('change',   () => loadPorts(destCountrySel.value,   destPortSel,   null));

    // Re-populate ports if old() values exist after validation failure
    const oldOriginCountry = originCountrySel?.value;
    const oldDestCountry   = destCountrySel?.value;
    const oldOriginPort    = '{{ old('origin_port_id') }}';
    const oldDestPort      = '{{ old('destination_port_id') }}';

    if (oldOriginCountry) loadPorts(oldOriginCountry, originPortSel, oldOriginPort);
    if (oldDestCountry)   loadPorts(oldDestCountry,   destPortSel,   oldDestPort);
})();
</script>
@endsection
