@extends('layouts.admin')
@section('page-title', 'Kelola User')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0">Kelola User</h5>
        <p class="text-muted small mb-0">Kelola seluruh akun pengguna sistem.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Tambah User
    </a>
</div>

{{-- Search --}}
<form class="mb-4" method="GET" action="{{ route('admin.users.index') }}">
    <div class="input-group" style="max-width:380px;">
        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
        <input type="text" name="search" class="form-control border-start-0"
               placeholder="Cari nama atau email…" value="{{ $search ?? '' }}">
        @if($search)
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">✕</a>
        @endif
    </div>
</form>

<div class="admin-card">
    <div class="card-head">
        <h6><i class="bi bi-people me-2 text-primary"></i>Daftar User</h6>
        <small class="text-muted">{{ $users->total() }} total</small>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size:.84rem;">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Terdaftar</th>
                    <th class="pe-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td class="ps-4 text-muted">{{ $users->firstItem() + $i }}</td>
                    <td class="fw-semibold">{{ $u->name }}</td>
                    <td class="text-muted">{{ $u->email }}</td>
                    <td>
                        <span class="badge {{ $u->role?->name === 'Administrator' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }}">
                            {{ $u->role?->name ?? '—' }}
                        </span>
                    </td>
                    <td class="text-muted">{{ $u->created_at->format('d M Y') }}</td>
                    <td class="pe-4 text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($u->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST"
                                  onsubmit="return confirm('Hapus user {{ $u->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">
                    <i class="bi bi-people fs-2 d-block mb-2"></i> Tidak ada user ditemukan.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-4">{{ $users->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
