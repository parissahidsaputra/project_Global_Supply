@extends('layouts.admin')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:52px;height:52px;background:#eff6ff;">
                <i class="bi bi-people-fill text-primary fs-4"></i>
            </div>
            <div>
                <div class="stat-val">{{ number_format($stats['total_users']) }}</div>
                <div class="stat-lbl">Total Users</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:52px;height:52px;background:#f0fdf4;">
                <i class="bi bi-water text-success fs-4"></i>
            </div>
            <div>
                <div class="stat-val">{{ number_format($stats['total_ports']) }}</div>
                <div class="stat-lbl">Total Pelabuhan</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:52px;height:52px;background:#fefce8;">
                <i class="bi bi-file-earmark-text-fill text-warning fs-4"></i>
            </div>
            <div>
                <div class="stat-val">{{ number_format($stats['total_articles']) }}</div>
                <div class="stat-lbl">Artikel Analisis</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Users --}}
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="card-head">
                <h6><i class="bi bi-people me-2 text-primary"></i>5 User Terbaru</h6>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:.84rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="pe-4">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentUsers as $u)
                        <tr>
                            <td class="ps-4 fw-semibold">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:30px;height:30px;font-size:.75rem;font-weight:700;color:#1d4ed8;">
                                        {{ strtoupper(substr($u->name,0,1)) }}
                                    </div>
                                    {{ $u->name }}
                                </div>
                            </td>
                            <td class="text-muted">{{ $u->email }}</td>
                            <td>
                                <span class="badge {{ $u->role?->name === 'Administrator' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }}">
                                    {{ $u->role?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="pe-4 text-muted small">{{ $u->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">No users yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Articles --}}
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="card-head">
                <h6><i class="bi bi-file-earmark-text me-2 text-warning"></i>Artikel Terbaru</h6>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-warning">
                    Lihat Semua
                </a>
            </div>
            <div class="p-3">
                @forelse($recentArticles as $a)
                <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom">
                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:38px;height:38px;background:#fefce8;">
                        <i class="bi bi-file-text text-warning"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-semibold small text-truncate" style="max-width:220px;">{{ $a->title }}</div>
                        <div class="d-flex gap-2 mt-1">
                            <span class="badge {{ $a->status === 'Published' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}" style="font-size:.65rem;">
                                {{ $a->status }}
                            </span>
                            <span class="text-muted" style="font-size:.7rem;">{{ $a->category }}</span>
                        </div>
                    </div>
                    <div class="ms-auto text-muted flex-shrink-0" style="font-size:.7rem;">
                        {{ $a->created_at->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-file-earmark fs-2 d-block mb-2"></i>
                    Belum ada artikel.
                    <div class="mt-2">
                        <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-warning">Buat Artikel</a>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
