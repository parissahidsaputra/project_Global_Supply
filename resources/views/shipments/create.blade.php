@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="m-0"><i class="bi bi-plus-circle me-2"></i>Add Shipment</h2>
        <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm" style="border-radius: 12px;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-body p-4">
            <form action="{{ route('shipments.store') }}" method="POST">
                @csrf
                <div class="row g-4">

                    {{-- Origin --}}
                    <div class="col-12"><h6 class="text-muted text-uppercase fw-bold border-bottom pb-2">Origin</h6></div>

                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold mb-0">Origin Country <span class="text-danger">*</span></label>
                            <span id="origin_risk_badge" class="badge bg-secondary" style="font-size:0.75rem; display:none;">Risk: -</span>
                        </div>
                        <select id="origin_country_id" name="origin_country_id" class="form-select" required>
                            <option value="">Select Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('origin_country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->country_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Origin Port <span class="text-danger">*</span></label>
                        <select id="origin_port_id" name="origin_port_id" class="form-select" required disabled>
                            <option value="">Select country first</option>
                        </select>
                        <div class="form-text text-muted" id="origin_port_hint">Select an origin country to load available ports.</div>
                    </div>

                    {{-- Destination --}}
                    <div class="col-12"><h6 class="text-muted text-uppercase fw-bold border-bottom pb-2">Destination</h6></div>

                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold mb-0">Destination Country <span class="text-danger">*</span></label>
                            <span id="dest_risk_badge" class="badge bg-secondary" style="font-size:0.75rem; display:none;">Risk: -</span>
                        </div>
                        <select id="destination_country_id" name="destination_country_id" class="form-select" required>
                            <option value="">Select Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('destination_country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->country_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Destination Port <span class="text-danger">*</span></label>
                        <select id="destination_port_id" name="destination_port_id" class="form-select" required disabled>
                            <option value="">Select country first</option>
                        </select>
                        <div class="form-text text-muted" id="destination_port_hint">Select a destination country to load available ports.</div>
                    </div>

                    {{-- Cargo --}}
                    <div class="col-12"><h6 class="text-muted text-uppercase fw-bold border-bottom pb-2">Cargo</h6></div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Cargo Type <span class="text-danger">*</span></label>
                        <select name="cargo_type" class="form-select" required>
                            <option value="">Select Cargo Type</option>
                            @foreach($cargoTypes as $type)
                                <option value="{{ $type }}" {{ old('cargo_type') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                        <select name="shipment_status" class="form-select" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ old('shipment_status', 'Planning') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold">Cargo Description</label>
                        <textarea name="cargo_description" class="form-control" rows="3"
                                  placeholder="Optional description of cargo contents…">{{ old('cargo_description') }}</textarea>
                    </div>

                    {{-- Schedule --}}
                    <div class="col-12"><h6 class="text-muted text-uppercase fw-bold border-bottom pb-2">Schedule</h6></div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Departure Date <span class="text-danger">*</span></label>
                        <input type="date" name="departure_date" class="form-control"
                               value="{{ old('departure_date') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Estimated Arrival <span class="text-danger">*</span></label>
                        <input type="date" name="estimated_arrival" class="form-control"
                               value="{{ old('estimated_arrival') }}" required>
                    </div>

                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Save Shipment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    'use strict';

    const PORTS_URL   = '/ports/by-country/';
    const RISK_URL    = '/dashboard/country-risk/';
    const oldOrigin   = '{{ old('origin_port_id') }}';
    const oldDest     = '{{ old('destination_port_id') }}';

    /**
     * Fetch country risk and update badge
     */
    function loadCountryRisk(countryId, badgeEl) {
        if (!countryId) {
            badgeEl.style.display = 'none';
            return;
        }
        
        badgeEl.style.display = 'inline-block';
        badgeEl.className = 'badge bg-secondary';
        badgeEl.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Calibrating...';

        fetch(RISK_URL + countryId, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network error');
            return res.json();
        })
        .then(data => {
            if (data.error) throw new Error(data.error);
            
            let bgClass = 'bg-success';
            if (data.risk_level === 'MEDIUM') bgClass = 'bg-warning text-dark';
            if (data.risk_level === 'HIGH') bgClass = 'bg-danger';

            badgeEl.className = 'badge ' + bgClass;
            badgeEl.innerHTML = `<i class="bi bi-shield-exclamation"></i> Risk: ${data.total_score} (${data.risk_level})`;
        })
        .catch(() => {
            badgeEl.className = 'badge bg-danger';
            badgeEl.textContent = 'Risk: Error';
        });
    }

    /**
     * Fetch ports for countryId and populate the given <select>.
     * Re-selects oldPortId if it matches a returned port (for validation re-display).
     */
    function loadPorts(countryId, selectEl, hintEl, oldPortId = null) {
        selectEl.disabled = true;
        selectEl.innerHTML = '<option value="">Loading ports…</option>';
        hintEl.textContent  = '';

        if (!countryId) {
            selectEl.innerHTML = '<option value="">Select country first</option>';
            hintEl.textContent = 'Select a country to load available ports.';
            return;
        }

        fetch(PORTS_URL + countryId, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (res) {
            if (!res.ok) throw new Error('Network error ' + res.status);
            return res.json();
        })
        .then(function (ports) {
            selectEl.innerHTML = '<option value="">Select Port</option>';

            if (ports.length === 0) {
                selectEl.innerHTML = '<option value="">No ports available for this country</option>';
                hintEl.textContent  = 'No registered ports found for the selected country.';
                return;
            }

            ports.forEach(function (port) {
                const opt       = document.createElement('option');
                opt.value       = port.id;
                opt.textContent = port.port_name + (port.port_code ? ' (' + port.port_code + ')' : '');
                if (String(oldPortId) === String(port.id)) {
                    opt.selected = true;
                }
                selectEl.appendChild(opt);
            });

            selectEl.disabled = false;
            hintEl.textContent = ports.length + ' port(s) available.';
        })
        .catch(function () {
            selectEl.innerHTML = '<option value="">Error loading ports — try again</option>';
            hintEl.textContent  = 'Could not fetch ports. Please refresh.';
        });
    }

    // ── Origin wiring ─────────────────────────────────────────────
    const originCountryEl = document.getElementById('origin_country_id');
    const originPortEl    = document.getElementById('origin_port_id');
    const originHintEl    = document.getElementById('origin_port_hint');
    const originRiskBadge = document.getElementById('origin_risk_badge');

    originCountryEl.addEventListener('change', function () {
        loadPorts(this.value, originPortEl, originHintEl);
        loadCountryRisk(this.value, originRiskBadge);
    });

    // ── Destination wiring ────────────────────────────────────────
    const destCountryEl = document.getElementById('destination_country_id');
    const destPortEl    = document.getElementById('destination_port_id');
    const destHintEl    = document.getElementById('destination_port_hint');
    const destRiskBadge = document.getElementById('dest_risk_badge');

    destCountryEl.addEventListener('change', function () {
        loadPorts(this.value, destPortEl, destHintEl);
        loadCountryRisk(this.value, destRiskBadge);
    });

    // ── Re-populate on validation failure (old() values) ─────────
    const initOriginCountry = originCountryEl.value;
    if (initOriginCountry) {
        loadPorts(initOriginCountry, originPortEl, originHintEl, oldOrigin);
        loadCountryRisk(initOriginCountry, originRiskBadge);
    }

    const initDestCountry = destCountryEl.value;
    if (initDestCountry) {
        loadPorts(initDestCountry, destPortEl, destHintEl, oldDest);
        loadCountryRisk(initDestCountry, destRiskBadge);
    }

}());
</script>
@endsection
