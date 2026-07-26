@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="m-0"><i class="bi bi-currency-exchange me-2 text-primary"></i>{{ __('currency.title') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('currency.subtitle') }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('currency.compare') }}" class="btn btn-outline-primary btn-sm px-3">
                <i class="bi bi-arrow-left-right me-1"></i> {{ __('currency.compare_btn') }}
            </a>
            <span class="badge bg-success-subtle text-success px-3 py-2 fs-6">
                <i class="bi bi-graph-up me-1"></i> {{ __('app.market_intel') }}
            </span>
        </div>
    </div>

    {{-- Summary Cards --}}
    @php
        $allRates = $exchangeRates->getCollection();
        $totalCurrencies = $allRates->unique('target_currency')->count();
        $avgRate = $allRates->avg('exchange_rate');
        $minRate = $allRates->sortBy('exchange_rate')->first();
        $maxRate = $allRates->sortByDesc('exchange_rate')->first();
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-currency-exchange text-primary fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('currency.total_records') }}</div>
                        <div class="fw-bold fs-4">{{ $exchangeRates->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-cash-coin text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('currency.currencies_tracked') }}</div>
                        <div class="fw-bold fs-4">{{ $totalCurrencies }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-arrow-up-circle text-success fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('currency.strongest_usd') }}</div>
                        <div class="fw-bold">
                            @if($minRate)
                                <span class="badge bg-success-subtle text-success">{{ $minRate->target_currency }}</span>
                                <small class="d-block text-muted">{{ number_format($minRate->exchange_rate, 4) }}</small>
                            @else —
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger-subtle d-flex align-items-center justify-content-center" style="width:48px;height:48px;flex-shrink:0;">
                        <i class="bi bi-arrow-down-circle text-danger fs-5"></i>
                    </div>
                    <div>
                        <div class="text-muted small">{{ __('currency.weakest_usd') }}</div>
                        <div class="fw-bold">
                            @if($maxRate)
                                <span class="badge bg-danger-subtle text-danger">{{ $maxRate->target_currency }}</span>
                                <small class="d-block text-muted">{{ number_format($maxRate->exchange_rate, 4) }}</small>
                            @else —
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Supply Chain Impact Notice --}}
    <div class="alert alert-primary border-0 shadow-sm mb-4 d-flex align-items-start gap-3" style="border-radius:12px;">
        <i class="bi bi-lightbulb-fill text-primary fs-5 flex-shrink-0 mt-1"></i>
        <div>
            <strong>{{ __('currency.impact_notice_title') }}</strong>
            {{ __('currency.impact_notice_body') }}
        </div>
    </div>

    {{-- Exchange Rates Table --}}
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-white border-bottom p-4" style="border-radius:16px 16px 0 0;">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2 text-primary"></i>{{ __('currency.exchange_intel') }}</h6>
                <small class="text-muted">{{ __('currency.base_currency') }} · {{ __('app.showing', ['from' => $exchangeRates->firstItem(), 'to' => $exchangeRates->lastItem(), 'total' => $exchangeRates->total()]) }}</small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>{{ __('currency.country') }}</th>
                            <th>{{ __('currency.currency') }}</th>
                            <th>{{ __('currency.rate_vs_usd') }}</th>
                            <th>{{ __('currency.volatility') }}</th>
                            <th>{{ __('currency.supply_impact') }}</th>
                            <th>{{ __('currency.last_updated') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exchangeRates as $index => $rate)
                        @php
                            $r = $rate->exchange_rate;
                            $vol = $r > 1000 ? __('currency.vol_high') : ($r > 100 ? __('currency.vol_medium') : __('currency.vol_low'));
                            $volRaw = $r > 1000 ? 'High' : ($r > 100 ? 'Medium' : 'Low');
                            $volClass = $volRaw === 'High' ? 'bg-danger-subtle text-danger' : ($volRaw === 'Medium' ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success');
                            $impact = $volRaw === 'High' ? __('currency.impact_high') : ($volRaw === 'Medium' ? __('currency.impact_medium') : __('currency.impact_low'));
                            $impactIcon = $volRaw === 'High' ? 'bi-arrow-up-right text-danger' : ($volRaw === 'Medium' ? 'bi-dash text-warning' : 'bi-arrow-down-right text-success');
                        @endphp
                        <tr>
                            <td class="ps-4 text-muted small">{{ $exchangeRates->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($rate->country && $rate->country->flag_url)
                                        <img src="{{ $rate->country->flag_url }}" width="20" alt=""
                                             style="border:1px solid #e5e7eb;border-radius:2px;height:14px;object-fit:cover;">
                                    @endif
                                    <span class="fw-semibold">{{ $rate->country->country_name ?? '—' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary fw-bold">{{ $rate->target_currency }}</span>
                            </td>
                            <td class="fw-bold font-monospace">{{ number_format($r, 4) }}</td>
                            <td>
                                <span class="badge {{ $volClass }}">{{ $vol }}</span>
                            </td>
                            <td class="small">
                                <i class="bi {{ $impactIcon }} me-1"></i>{{ $impact }}
                            </td>
                            <td><small class="text-muted">{{ $rate->updated_at->diffForHumans() }}</small></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-currency-exchange fs-2 d-block mb-2"></i>
                                {{ __('messages.no_exchange') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top p-4" style="border-radius:0 0 16px 16px;">
            {{ $exchangeRates->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
