@extends('layouts.admin')
@section('page-title', 'Tambah Pelabuhan')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.ports.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 class="fw-bold mb-0">Tambah Pelabuhan Baru</h5>
        <p class="text-muted small mb-0">Tambahkan data pelabuhan ke dalam sistem beserta lokasi peta.</p>
    </div>
</div>

<div class="admin-card" style="max-width:850px;">
    <div class="card-head"><h6><i class="bi bi-water me-2 text-primary"></i>Form & Peta Pelabuhan</h6></div>
    <div class="p-4">
        <form action="{{ route('admin.ports.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-sm-6">
                    <label class="form-label fw-semibold small">Negara <span class="text-danger">*</span></label>
                    <select name="country_id" id="country_id" class="form-select @error('country_id') is-invalid @enderror" required>
                        <option value="">— Pilih Negara —</option>
                        @foreach($countries as $c)
                        <option value="{{ $c->id }}" {{ old('country_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->country_name }}
                        </option>
                        @endforeach
                    </select>
                    @error('country_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-semibold small">UN/LOCODE <span class="text-danger">*</span></label>
                    <input type="text" name="port_code" class="form-control font-monospace @error('port_code') is-invalid @enderror"
                           value="{{ old('port_code') }}" required placeholder="e.g. SGSIN" maxlength="20">
                    @error('port_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Nama Pelabuhan <span class="text-danger">*</span></label>
                    <input type="text" name="port_name" class="form-control @error('port_name') is-invalid @enderror"
                           value="{{ old('port_name') }}" required placeholder="e.g. Port of Singapore">
                    @error('port_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-semibold small">Kota</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="e.g. Singapore">
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Active"   {{ old('status','Active') === 'Active'   ? 'selected' : '' }}>Aktif</option>
                        <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Interactive Map Picker --}}
                <div class="col-12 mt-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label class="form-label fw-semibold small mb-0">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i> Pilih Lokasi Koordinat Pelabuhan di Peta
                        </label>
                        <span class="badge bg-light text-secondary border fw-normal" style="font-size:0.75rem;">
                            <i class="bi bi-cursor-fill me-1 text-primary"></i> Klik peta atau seret marker untuk set Latitude & Longitude
                        </span>
                    </div>
                    <div id="port-picker-map" style="height: 350px; border-radius: 12px; z-index: 1;" class="border shadow-sm"></div>
                </div>

                <div class="col-sm-6">
                    <label class="form-label fw-semibold small">Latitude</label>
                    <input type="number" name="latitude" id="latitude" step="any" class="form-control font-monospace @error('latitude') is-invalid @enderror"
                           value="{{ old('latitude') }}" placeholder="e.g. 1.2644">
                    @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-6">
                    <label class="form-label fw-semibold small">Longitude</label>
                    <input type="number" name="longitude" id="longitude" step="any" class="form-control font-monospace @error('longitude') is-invalid @enderror"
                           value="{{ old('longitude') }}" placeholder="e.g. 103.8222">
                    @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> Simpan Pelabuhan
                </button>
                <a href="{{ route('admin.ports.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const countryCoords = @json($countries->mapWithKeys(fn($c) => [$c->id => ['lat' => (float)$c->latitude, 'lng' => (float)$c->longitude, 'name' => $c->country_name]]));

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const countrySel = document.getElementById('country_id');

    let initialLat = latInput.value ? parseFloat(latInput.value) : -2.5489;
    let initialLng = lngInput.value ? parseFloat(lngInput.value) : 118.0149;
    let initialZoom = latInput.value ? 10 : 4;

    // Check if initial country selected has coordinates
    if (!latInput.value && countrySel && countrySel.value && countryCoords[countrySel.value]) {
        let c = countryCoords[countrySel.value];
        if (c.lat && c.lng) {
            initialLat = c.lat;
            initialLng = c.lng;
            initialZoom = 6;
        }
    }

    // Initialize Leaflet Map
    const map = L.map('port-picker-map').setView([initialLat, initialLng], initialZoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Custom Icon for Port Marker
    const portIcon = L.divIcon({
        className: 'custom-port-marker',
        html: `
            <div style="
                background: #2563eb;
                width: 32px; height: 32px;
                border-radius: 50%;
                border: 3px solid #ffffff;
                box-shadow: 0 4px 10px rgba(0,0,0,0.3);
                display: flex; align-items: center; justify-content: center;
                color: #ffffff; font-size: 14px;
            ">
                <i class="bi bi-water"></i>
            </div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 16]
    });

    const marker = L.marker([initialLat, initialLng], {
        draggable: true,
        icon: portIcon
    }).addTo(map);

    function updateInputs(lat, lng) {
        latInput.value = parseFloat(lat).toFixed(6);
        lngInput.value = parseFloat(lng).toFixed(6);
    }

    // Map Click Event
    map.on('click', function (e) {
        let lat = e.latlng.lat;
        let lng = e.latlng.lng;
        marker.setLatLng([lat, lng]);
        updateInputs(lat, lng);
    });

    // Marker Drag Event
    marker.on('dragend', function (e) {
        let position = marker.getLatLng();
        updateInputs(position.lat, position.lng);
    });

    // Country Dropdown Change Event
    if (countrySel) {
        countrySel.addEventListener('change', function () {
            let cid = this.value;
            if (countryCoords[cid]) {
                let c = countryCoords[cid];
                if (c.lat && c.lng) {
                    map.setView([c.lat, c.lng], 6, { animate: true });
                    marker.setLatLng([c.lat, c.lng]);
                    updateInputs(c.lat, c.lng);
                }
            }
        });
    }

    // Manual input change syncs map marker
    function syncFromInputs() {
        let lat = parseFloat(latInput.value);
        let lng = parseFloat(lngInput.value);
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], map.getZoom(), { animate: true });
        }
    }

    latInput.addEventListener('change', syncFromInputs);
    lngInput.addEventListener('change', syncFromInputs);
});
</script>
@endsection
