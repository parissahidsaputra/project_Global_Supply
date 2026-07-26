@extends('layouts.admin')
@section('page-title', 'Kelola Pelabuhan')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">Kelola Dataset Pelabuhan</h5>
        <p class="text-muted small mb-0">Kelola seluruh data pelabuhan dalam sistem.</p>
    </div>
    <a href="{{ route('admin.ports.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pelabuhan
    </a>
</div>

{{-- Search & Filter --}}
<form class="mb-4 row g-2 align-items-center" method="GET" action="{{ route('admin.ports.index') }}">
    <div class="col-sm-5">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="search" class="form-control border-start-0"
                   placeholder="Nama, kode, atau kota…" value="{{ $search ?? '' }}">
        </div>
    </div>
    <div class="col-sm-4">
        <select name="country_id" class="form-select">
            <option value="">Semua Negara</option>
            @foreach($countries as $c)
            <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>
                {{ $c->country_name }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Filter</button>
        @if($search || request('country_id'))
        <a href="{{ route('admin.ports.index') }}" class="btn btn-outline-danger ms-1">✕</a>
        @endif
    </div>
</form>

<div class="admin-card">
    <div class="card-head">
        <h6><i class="bi bi-water me-2 text-primary"></i>Direktori Pelabuhan</h6>
        <small class="text-muted">{{ $ports->total() }} total</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size:.84rem;">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Kode</th>
                    <th>Nama Pelabuhan</th>
                    <th>Negara</th>
                    <th>Kota</th>
                    <th>Status</th>
                    <th class="pe-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ports as $i => $port)
                <tr>
                    <td class="ps-4 text-muted">{{ $ports->firstItem() + $i }}</td>
                    <td class="font-monospace fw-bold text-primary">{{ $port->port_code }}</td>
                    <td class="fw-semibold">{{ $port->port_name }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($port->country?->flag_url)
                            <img src="{{ $port->country->flag_url }}" width="18"
                                 style="border-radius:2px;border:1px solid #ddd;height:12px;object-fit:cover;">
                            @endif
                            {{ $port->country?->country_name ?? '—' }}
                        </div>
                    </td>
                    <td class="text-muted">{{ $port->city ?? '—' }}</td>
                    <td>
                        @if($port->status === 'Active')
                        <span class="badge bg-success-subtle text-success">Aktif</span>
                        @else
                        <span class="badge bg-danger-subtle text-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="pe-4 text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.ports.edit', $port) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.ports.destroy', $port) }}" method="POST"
                                  onsubmit="return confirm('Hapus pelabuhan {{ $port->port_name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">
                    <i class="bi bi-water fs-2 d-block mb-2"></i>Tidak ada pelabuhan ditemukan.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($ports->hasPages())
    <div class="p-4">{{ $ports->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
