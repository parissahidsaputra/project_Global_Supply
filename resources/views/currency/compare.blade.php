@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('currency.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>{{ __('buttons.back') }}
                </a>
                <h2 class="m-0"><i class="bi bi-arrow-left-right me-2 text-primary"></i>{{ __('currency.compare_title') }}</h2>
            </div>
            <p class="text-muted mb-0 mt-1 small ms-1">{{ __('currency.compare_subtitle') }}</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">
            <i class="bi bi-currency-exchange me-1"></i> {{ __('app.market_intel') }}
        </span>
    </div>

    {{-- Error Alert --}}
    @if(session('compare_error'))
    <div class="alert alert-warning border-0 shadow-sm mb-4 d-flex align-items-center gap-2" style="border-radius:12px;">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
        <span>
            @php $errKey = session('compare_error'); @endphp
            {{ __('currency.' . (in_array($errKey, ['same_country','no_data_a','no_data_b']) ? 'compare_' . $errKey : 'compare_same_country')) }}
        </span>
    </div>
    @endif

    {{-- ═══════ COMPARISON FORM ═══════ --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius:16px;">
        <div class="card-body p-4">
            <form id="compare-form" action="{{ route('currency.do-compare') }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">

                    {{-- Country A --}}
                    <div class="col-md-5">
                        <label class="form-label fw-semibold text-muted small">
                            <i class="bi bi-geo-alt me-1 text-primary"></i>{{ __('currency.compare_country_a') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select name="country_a" id="country_a"
                                class="form-select @error('country_a') is-invalid @enderror" required>
                            <option value="">{{ __('currency.compare_select') }}</option>
                            @foreach($countries as $c)
                                @php
                                    $label = ($c->flag_url ? '' : '') . $c->country_name .
                                             ($c->currency_code ? ' (' . $c->currency_code . ')' : '');
                                @endphp
                                <option value="{{ $c->id }}"
                                    {{ old('country_a', session('compare_result.country_a.id')) == $c->id ? 'selected' : '' }}>
                                    {{ $c->country_name }}{{ $c->currency_code ? ' (' . $c->currency_code . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- VS divider --}}
                    <div class="col-md-2 text-center d-flex align-items-end justify-content-center pb-1">
                        <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center"
                             style="width:44px;height:44px;">
                            <span class="text-white fw-bold small">VS</span>
                        </div>
                    </div>

                    {{-- Country B --}}
                    <div class="col-md-5">
                        <label class="form-label fw-semibold text-muted small">
                            <i class="bi bi-geo-alt-fill me-1 text-success"></i>{{ __('currency.compare_country_b') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select name="country_b" id="country_b"
                                class="form-select @error('country_b') is-invalid @enderror" required>
                            <option value="">{{ __('currency.compare_select') }}</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('country_b', session('compare_result.country_b.id')) == $c->id ? 'selected' : '' }}>
                                    {{ $c->country_name }}{{ $c->currency_code ? ' (' . $c->currency_code . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Submit --}}
                    <div class="col-12 pt-2">
                        <button type="submit" id="compare-btn" class="btn btn-primary px-5 fw-bold">
                            <i class="bi bi-arrow-left-right me-2" id="compare-icon"></i>
                            <span id="compare-btn-text">{{ __('currency.compare_go') }}</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════ RESULT PANEL ═══════ --}}
    @php $result = session('compare_result'); @endphp
    @if($result)
    @php
        $cA        = $result['country_a'];
        $cB        = $result['country_b'];
        $crossAB   = $result['cross_ab'];
        $crossBA   = $result['cross_ba'];
        $riskLevel = $result['risk_level'];
        $riskReason= $result['risk_reason'];
        $lastUpd   = $result['last_updated'];

        $riskColor = $riskLevel === 'HIGH'   ? '#dc2626'
                   : ($riskLevel === 'MEDIUM' ? '#d97706' : '#16a34a');
        $riskBg    = $riskLevel === 'HIGH'   ? 'bg-danger-subtle text-danger'
                   : ($riskLevel === 'MEDIUM' ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success');
        $riskIcon  = $riskLevel === 'HIGH'   ? '🔴'
                   : ($riskLevel === 'MEDIUM' ? '🟡' : '🟢');
        $riskLabel = $riskLevel === 'HIGH'   ? __('shipments.status_high_risk')
                   : ($riskLevel === 'MEDIUM' ? __('shipments.status_moderate')  : __('shipments.status_safe'));
    @endphp

    <div class="row g-4">

        {{-- ─── Country flags + currency cards ─── --}}
        <div class="col-md-5">
            <div class="card shadow-sm border-0 h-100 text-center" style="border-radius:16px; border-top:4px solid #1d4ed8;">
                <div class="card-body p-4">
                    @if($cA['flag'])
                        <img src="{{ $cA['flag'] }}" width="48" alt="{{ $cA['name'] }}"
                             style="border-radius:4px;border:1px solid #e5e7eb;height:32px;object-fit:cover;" class="mb-3">
                    @else
                        <div class="fs-2 mb-3">🏳</div>
                    @endif
                    <h5 class="fw-bold mb-1">{{ $cA['name'] }}</h5>
                    <span class="badge bg-primary-subtle text-primary fs-5 px-3 py-2">
                        {{ $cA['currency_code'] }}
                    </span>
                    <div class="mt-3 text-muted small">
                        <div class="slbl-sm">{{ __('currency.compare_vs_usd') }}</div>
                        <div class="fw-semibold">1 USD = <span class="font-monospace">{{ $cA['rate_formatted'] }}</span> {{ $cA['currency_code'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Cross-rate central panel ─── --}}
        <div class="col-md-2 d-flex flex-column align-items-center justify-content-center gap-3">
            <div class="display-5 fw-bold text-muted opacity-30">⇄</div>
        </div>

        {{-- ─── Country B card ─── --}}
        <div class="col-md-5">
            <div class="card shadow-sm border-0 h-100 text-center" style="border-radius:16px; border-top:4px solid #16a34a;">
                <div class="card-body p-4">
                    @if($cB['flag'])
                        <img src="{{ $cB['flag'] }}" width="48" alt="{{ $cB['name'] }}"
                             style="border-radius:4px;border:1px solid #e5e7eb;height:32px;object-fit:cover;" class="mb-3">
                    @else
                        <div class="fs-2 mb-3">🏳</div>
                    @endif
                    <h5 class="fw-bold mb-1">{{ $cB['name'] }}</h5>
                    <span class="badge bg-success-subtle text-success fs-5 px-3 py-2">
                        {{ $cB['currency_code'] }}
                    </span>
                    <div class="mt-3 text-muted small">
                        <div class="slbl-sm">{{ __('currency.compare_vs_usd') }}</div>
                        <div class="fw-semibold">1 USD = <span class="font-monospace">{{ $cB['rate_formatted'] }}</span> {{ $cB['currency_code'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Cross-rate result card ─── --}}
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius:16px; border-left:4px solid #1d4ed8;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-4 text-primary">
                        <i class="bi bi-currency-exchange me-2"></i>{{ __('currency.compare_result_title') }}
                    </h6>
                    <div class="row g-4 align-items-center">

                        {{-- A → B --}}
                        <div class="col-md-5">
                            <div class="p-3 rounded-3" style="background:#eff6ff;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    @if($cA['flag'])
                                        <img src="{{ $cA['flag'] }}" width="20"
                                             style="border-radius:2px;border:1px solid #ddd;height:14px;object-fit:cover;">
                                    @endif
                                    <span class="fw-semibold small">{{ $cA['currency_code'] }} → {{ $cB['currency_code'] }}</span>
                                </div>
                                <div class="fs-4 fw-bold font-monospace text-primary">
                                    1 {{ $cA['currency_code'] }} = {{ $crossAB ?? '—' }} {{ $cB['currency_code'] }}
                                </div>
                                <div class="text-muted small mt-1">
                                    {{ __('currency.compare_cross_ab', ['a' => $cA['currency_code'], 'rate' => $crossAB ?? '—', 'b' => $cB['currency_code']]) }}
                                </div>
                            </div>
                        </div>

                        {{-- Swap arrow --}}
                        <div class="col-md-2 text-center">
                            <i class="bi bi-arrow-left-right text-muted fs-3"></i>
                        </div>

                        {{-- B → A --}}
                        <div class="col-md-5">
                            <div class="p-3 rounded-3" style="background:#f0fdf4;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    @if($cB['flag'])
                                        <img src="{{ $cB['flag'] }}" width="20"
                                             style="border-radius:2px;border:1px solid #ddd;height:14px;object-fit:cover;">
                                    @endif
                                    <span class="fw-semibold small">{{ $cB['currency_code'] }} → {{ $cA['currency_code'] }}</span>
                                </div>
                                <div class="fs-4 fw-bold font-monospace text-success">
                                    1 {{ $cB['currency_code'] }} = {{ $crossBA ?? '—' }} {{ $cA['currency_code'] }}
                                </div>
                                <div class="text-muted small mt-1">
                                    {{ __('currency.compare_cross_ab', ['a' => $cB['currency_code'], 'rate' => $crossBA ?? '—', 'b' => $cA['currency_code']]) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- USD comparison table --}}
                    <div class="mt-4 pt-3 border-top">
                        <h6 class="text-muted small fw-bold text-uppercase mb-3">
                            <i class="bi bi-graph-up me-1"></i>{{ __('currency.compare_vs_usd') }}
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0" style="max-width:480px;">
                                <tbody>
                                    <tr>
                                        <td class="fw-semibold">
                                            @if($cA['flag'])
                                                <img src="{{ $cA['flag'] }}" width="18"
                                                     style="border-radius:2px;border:1px solid #ddd;height:12px;object-fit:cover;" class="me-1">
                                            @endif
                                            {{ $cA['currency_code'] }}
                                        </td>
                                        <td class="font-monospace">1 USD = {{ $cA['rate_formatted'] }} {{ $cA['currency_code'] }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold">
                                            @if($cB['flag'])
                                                <img src="{{ $cB['flag'] }}" width="18"
                                                     style="border-radius:2px;border:1px solid #ddd;height:12px;object-fit:cover;" class="me-1">
                                            @endif
                                            {{ $cB['currency_code'] }}
                                        </td>
                                        <td class="font-monospace">1 USD = {{ $cB['rate_formatted'] }} {{ $cB['currency_code'] }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── Risk Status ─── --}}
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius:16px; border-left:4px solid {{ $riskColor }};">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="fs-3">{{ $riskIcon }}</span>
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">{{ __('currency.risk_label') }}</div>
                            <span class="badge {{ $riskBg }} fs-6 px-3 py-2">{{ $riskLabel }}</span>
                        </div>
                    </div>
                    <p class="mb-0 text-muted small mt-2">{{ __($riskReason) }}</p>
                </div>
            </div>
        </div>

        {{-- ─── Last Updated ─── --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius:16px;">
                <div class="card-body p-4">
                    <div class="text-muted small fw-bold text-uppercase mb-2">
                        <i class="bi bi-clock me-1"></i>{{ __('currency.compare_last_updated') }}
                    </div>
                    <div class="fw-semibold">
                        {{ $lastUpd instanceof \Carbon\Carbon
                            ? $lastUpd->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                            : \Carbon\Carbon::parse($lastUpd)->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                        }}
                    </div>
                    <div class="text-muted mt-3" style="font-size:.72rem;">
                        <i class="bi bi-info-circle me-1"></i>{{ __('currency.compare_source') }}
                    </div>
                </div>
            </div>
        </div>

    </div>{{-- end result row --}}
    @endif

</div>
@endsection

@section('scripts')
<script>
(function () {
    'use strict';

    const form    = document.getElementById('compare-form');
    const btn     = document.getElementById('compare-btn');
    const btnText = document.getElementById('compare-btn-text');
    const icon    = document.getElementById('compare-icon');
    const selA    = document.getElementById('country_a');
    const selB    = document.getElementById('country_b');

    if (!form) return;

    // Client-side same-country validation before submit
    form.addEventListener('submit', function (e) {
        if (selA.value && selB.value && selA.value === selB.value) {
            e.preventDefault();
            alert('{{ __('currency.compare_same_country') }}');
            return;
        }
        // Show loading state
        btn.disabled  = true;
        btnText.textContent = '{{ __('app.loading') }}';
        icon.className = 'spinner-border spinner-border-sm me-2';
    });
})();
</script>

<style>
.slbl-sm {
    font-size: .63rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: #64748b;
    margin-bottom: .2rem;
}
</style>
@endsection
