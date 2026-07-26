@extends('layouts.app')

@section('content')
{{-- ═══════════════════════════════════════════════════════════════
     GLOBAL SUPPLY CHAIN RISK INTELLIGENCE
     Country Intelligence Executive Dashboard
     Bootstrap 5 · Leaflet 1.9 · Chart.js 4.4 · Flat / Academic
     ═══════════════════════════════════════════════════════════════ --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>
:root{
  --pri:#1d4ed8;--pri-lt:#eff6ff;
  --srf:#fff;--bg:#f1f5f9;--bdr:#e2e8f0;
  --txt:#1e293b;--muted:#64748b;
  --low:#16a34a;--med:#d97706;--hi:#dc2626;
  --r:12px;--sh:0 1px 3px rgba(0,0,0,.07),0 1px 2px rgba(0,0,0,.04);
}
body{background:var(--bg)}
/* cards */
.dc{background:var(--srf);border:1px solid var(--bdr);border-radius:var(--r);box-shadow:var(--sh);padding:1.25rem 1.5rem}
/* section labels */
.slbl{font-size:.67rem;font-weight:700;text-transform:uppercase;letter-spacing:.09em;color:var(--muted);margin-bottom:.6rem}
.shdr{display:flex;align-items:center;gap:.5rem;padding-bottom:.5rem;border-bottom:2px solid var(--pri);margin-bottom:1rem}
.shdr h6{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--pri);margin:0}
.sdiv{border:none;border-top:1px solid var(--bdr);margin:1.75rem 0}
/* executive banner */
.exec-banner{background:linear-gradient(135deg,#0f2557 0%,#1d4ed8 65%,#2563eb 100%);color:#fff;border-radius:var(--r);padding:1.5rem 2rem;margin-bottom:1.5rem}
.estat{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.18);border-radius:10px;padding:.75rem 1rem;text-align:center}
/* global KPI cards */
.gkpi{border-left:4px solid var(--pri)}
.gkpi.ok{border-left-color:var(--low)} .gkpi.warn{border-left-color:var(--med)} .gkpi.danger{border-left-color:var(--hi)}
.gkpi-ico{width:40px;height:40px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
.gkpi-val{font-size:1.35rem;font-weight:800;color:var(--txt);line-height:1.1}
.gkpi-lbl{font-size:.67rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);margin-top:.15rem}
/* country KPI strip */
.ck-item{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:.8rem 1rem;border-right:1px solid var(--bdr);text-align:center;min-width:0}
.ck-item:last-child{border-right:none}
.ck-val{font-size:1rem;font-weight:700;color:var(--txt)}
.ck-sub{font-size:.63rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);margin-top:.15rem}
.ck-na{font-size:.75rem;color:var(--muted);font-style:italic}
/* risk gauge */
.rg{width:138px;height:138px;border-radius:50%;border:7px solid;margin:0 auto .75rem;display:flex;flex-direction:column;align-items:center;justify-content:center}
.rg .rg-n{font-size:2.5rem;font-weight:900;line-height:1}
.rg .rg-l{font-size:.6rem;font-weight:800;letter-spacing:.1em}
.risk-low{border-color:var(--low);color:var(--low)}
.risk-medium{border-color:var(--med);color:var(--med)}
.risk-high{border-color:var(--hi);color:var(--hi)}
/* score bars */
.strack{height:8px;background:#f1f5f9;border-radius:99px;overflow:hidden;margin-top:.25rem}
.sfill{height:100%;border-radius:99px;transition:width .5s cubic-bezier(.4,0,.2,1)}
/* maps */
#intel-map{height:500px;border-radius:10px;z-index:0}
#port-map{height:360px;border-radius:10px;z-index:0}
/* news */
.ni{border-bottom:1px solid var(--bdr);padding:.85rem 0}.ni:last-child{border-bottom:none}
.nsrc{font-size:.65rem;font-weight:600;background:var(--pri-lt);color:var(--pri);padding:.15rem .45rem;border-radius:99px;white-space:nowrap}
/* port list */
.pr{padding:.55rem 0;border-bottom:1px solid var(--bdr)}.pr:last-child{border-bottom:none}
/* country selector bar */
.selbar{background:var(--srf);border:1px solid var(--bdr);border-radius:var(--r);padding:.85rem 1.25rem;box-shadow:var(--sh);margin-bottom:1.5rem}
/* Leaflet div icon */
.leaflet-div-icon{background:transparent;border:none}
.wico{font-size:1.4rem;line-height:1;filter:drop-shadow(0 1px 2px rgba(0,0,0,.5))}
/* spinner */
#ov{display:none;position:fixed;inset:0;z-index:9999;background:rgba(255,255,255,.45);backdrop-filter:blur(2px);align-items:center;justify-content:center}
#ov.on{display:flex}
.chart-w{position:relative}
/* pulse animation for highlighted map marker */
@keyframes pulse-marker{
  0%  { box-shadow:0 0 0 3px rgba(37,99,235,.55),0 0 12px rgba(0,0,0,.35); }
  50% { box-shadow:0 0 0 8px rgba(37,99,235,.15),0 0 18px rgba(0,0,0,.25); }
  100%{ box-shadow:0 0 0 3px rgba(37,99,235,.55),0 0 12px rgba(0,0,0,.35); }
}
</style>

{{-- Spinner --}}
<div id="ov"><div class="text-center"><div class="spinner-border text-primary" style="width:2.5rem;height:2.5rem"></div><div class="mt-2 text-muted" style="font-size:.8rem">{{ __('app.loading') }}</div></div></div>

{{-- ── Page header ─────────────────────────────────────────────── --}}
<div class="d-flex align-items-start justify-content-between mb-3 flex-wrap gap-2">
  <div>
    <h4 class="fw-bold mb-0" style="color:#0f2557">
      <i class="bi bi-globe-americas me-2" style="color:var(--pri)"></i>{{ __('dashboard.title') }}
    </h4>
    <p class="mb-0" style="font-size:.78rem;color:var(--muted)">
      {{ __('dashboard.subtitle') }} &nbsp;·&nbsp; {{ now()->format('d M Y H:i') }} UTC
    </p>
  </div>
  <div class="d-flex gap-2 align-items-center flex-wrap">
    <img id="hdr-flag" src="{{ $kpi['flag_url'] ?? '' }}" alt="flag"
         style="height:22px;border-radius:3px;border:1px solid var(--bdr);{{ $kpi && $kpi['flag_url'] ? '' : 'display:none' }}">
    <span id="hdr-region" class="badge text-bg-light border" style="font-size:.73rem;font-weight:500">
      {{ $kpi['region'] ?? '' }}
    </span>
  </div>
</div>


{{-- ════ 1. EXECUTIVE SUMMARY ════════════════════════════════════ --}}
<div class="exec-banner">
  <div class="row align-items-center gy-3">
    <div class="col-lg-7">
      <p class="mb-1" style="font-size:.7rem;opacity:.7;text-transform:uppercase;letter-spacing:.09em">
        <i class="bi bi-shield-check me-1"></i>{{ __('dashboard.executive_summary') }}
      </p>
      <p class="mb-0" style="font-size:.98rem;line-height:1.75">
        @if($global_summary)
          {{ __('dashboard.platform_monitors') }}
          <strong>{{ number_format($global_summary['total_countries']) }} {{ __('dashboard.countries') }}</strong>
          {{ __('dashboard.and') }} <strong>{{ number_format($global_summary['total_ports']) }} {{ __('dashboard.ports') }}</strong> {{ __('dashboard.worldwide_tracking') }}
          <strong>{{ number_format($global_summary['total_weather']) }}</strong> {{ __('dashboard.weather_observations') }}
          {{ __('dashboard.and') }} <strong>{{ number_format($global_summary['total_news']) }}</strong> {{ __('dashboard.news_signals_text') }}
          @if(!empty($global_summary['top_risk_country']) && $global_summary['top_risk_country'] !== 'N/A')
            <strong>{{ $global_summary['top_risk_country'] }}</strong> {{ __('dashboard.holds_highest_risk') }}
            <span class="badge @if($global_summary['top_risk_level']==='HIGH') bg-danger @elseif($global_summary['top_risk_level']==='MEDIUM') bg-warning text-dark @else bg-success @endif">
              {{ $global_summary['top_risk_level'] }} RISK
            </span>.
          @else
            {{ __('dashboard.no_high_risk') }}
          @endif
        @else
          {{ __('dashboard.no_data') }}
        @endif
      </p>
    </div>
    <div class="col-lg-5">
      <div class="row g-2">
        @foreach([
          [$global_summary['total_countries']??0,'Countries'],
          [$global_summary['total_ports']??0,'Ports'],
          [$global_summary['total_weather']??0,'Weather'],
          [$global_summary['total_news']??0,'News'],
        ] as [$v,$l])
        <div class="col-6 col-md-3 col-lg-6">
          <div class="estat"><div style="font-size:1.6rem;font-weight:900">{{ number_format($v) }}</div>
          <div style="font-size:.67rem;opacity:.8">{{ $l }}</div></div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</div>

{{-- ════ 2. COUNTRY SELECTOR ══════════════════════════════════════ --}}
{{-- Flash messages from favorite store (above selbar) --}}
@if(session('fav_success'))
<div class="alert alert-success border-0 shadow-sm mb-3 d-flex align-items-center gap-2 py-2 px-3"
     style="border-radius:10px;font-size:.85rem;" id="fav-alert">
    <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
    <span>{{ session('fav_success') }}</span>
    <button type="button" class="btn-close ms-auto btn-close-sm" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('fav_warning'))
<div class="alert alert-warning border-0 shadow-sm mb-3 d-flex align-items-center gap-2 py-2 px-3"
     style="border-radius:10px;font-size:.85rem;" id="fav-alert">
    <i class="bi bi-exclamation-triangle-fill text-warning flex-shrink-0"></i>
    <span>{{ session('fav_warning') }}</span>
    <button type="button" class="btn-close ms-auto btn-close-sm" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="selbar">
  <div class="row align-items-center g-2">
    <div class="col-auto">
      <label class="slbl mb-0" style="font-size:.7rem">
        <i class="bi bi-pin-map-fill me-1" style="color:var(--pri)"></i>{{ __('dashboard.select_country') }}
      </label>
    </div>
    <div class="col-md-4 col-lg-3">
      <select id="country-sel" class="form-select form-select-sm" style="border-radius:8px;border-color:var(--bdr)">
        @forelse($countries as $c)
          <option value="{{ $c->id }}"
            {{ $selected_country && $selected_country->id===$c->id ? 'selected' : '' }}>
            {{ $c->country_name }}@if($c->iso2_code) ({{ $c->iso2_code }})@endif
          </option>
        @empty
          <option value="">No countries — sync data first</option>
        @endforelse
      </select>
    </div>

    {{-- ⭐ Add to Favorite Monitoring button --}}
    <div class="col-auto">
      <form id="fav-form" action="{{ route('favorite-monitoring.store-dashboard') }}" method="POST">
        @csrf
        <input type="hidden" name="country_id" id="fav-country-id"
               value="{{ $selected_country?->id ?? ($countries->first()?->id ?? '') }}">
        <button type="submit" id="fav-btn"
                class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1"
                title="{{ __('favorites.add_favorite') }}"
                style="border-radius:8px;">
            <i class="bi bi-star-fill text-warning"></i>
            <span class="d-none d-sm-inline">{{ __('favorites.add_favorite') }}</span>
        </button>
      </form>
    </div>

    <div class="col-auto ms-auto d-none d-md-block">
      <span class="text-muted" style="font-size:.73rem">
        <i class="bi bi-info-circle me-1"></i>Selecting a country refreshes all widgets.
      </span>
    </div>
  </div>
</div>
{{-- ════ 3. GLOBAL COUNTRY INTELLIGENCE MAP ════════════════════════ --}}
<div class="mb-4">
    <div class="shdr mb-2 d-flex justify-content-between">
        <div>
            <i class="bi bi-globe2"></i><h6>{{ __('dashboard.global_map') }}</h6>
        </div>
        <div style="font-size: 0.7rem; color: var(--muted); font-weight: 600;">
            Main Component
        </div>
    </div>
    <div class="dc p-0" style="overflow: hidden;">
        <div class="d-flex justify-content-between px-3 py-2 bg-light border-bottom" style="font-size: 0.75rem;">
            <div>
                <span class="me-3"><i class="bi bi-circle-fill text-success" style="font-size: 0.6rem;"></i> Low Risk</span>
                <span class="me-3"><i class="bi bi-circle-fill text-warning" style="font-size: 0.6rem;"></i> Medium Risk</span>
                <span class="me-3"><i class="bi bi-circle-fill text-danger" style="font-size: 0.6rem;"></i> High Risk</span>
            </div>
            <div>
                <span class="me-2">☀ Clear</span>
                <span class="me-2">🌧 Rain</span>
                <span class="me-2">⛈ Storm</span>
                <span class="me-2">🌪 Strong Wind</span>
                <span class="text-muted fst-italic">🖱 Click marker for details</span>
            </div>
        </div>
        <div id="intel-map" style="border-radius: 0; border: none; z-index: 1;"></div>
    </div>
</div>

{{-- ════ 4. GLOBAL KPI DASHBOARD ═══════════════════════════════════ --}}
<div class="mb-4">
    <div class="shdr mb-2">
        <i class="bi bi-speedometer2"></i><h6>{{ __('dashboard.global_kpi') }}</h6>
    </div>
    <div class="row g-3">
        <!-- 1 -->
        <div class="col-md-4 col-lg-2">
            <div class="dc gkpi" style="border-left-color: #3b82f6; padding: 1rem;">
                <div class="d-flex align-items-center gap-3">
                    <div class="gkpi-ico" style="color: #3b82f6; background: rgba(59,130,246,0.1);"><i class="bi bi-globe"></i></div>
                    <div>
                        <div class="gkpi-val">{{ $global_kpi['countries_count'] ?? 0 }}</div>
                        <div class="gkpi-lbl">{{ __('dashboard.countries_monitored') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- 2 -->
        <div class="col-md-4 col-lg-2">
            <div class="dc gkpi" style="border-left-color: #10b981; padding: 1rem;">
                <div class="d-flex align-items-center gap-3">
                    <div class="gkpi-ico" style="color: #10b981; background: rgba(16,185,129,0.1);"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <div class="gkpi-val">{{ $global_kpi['ports_count'] ?? 0 }}</div>
                        <div class="gkpi-lbl">{{ __('dashboard.ports_tracked') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- 3 -->
        <div class="col-md-4 col-lg-2">
            <div class="dc gkpi" style="border-left-color: #0ea5e9; padding: 1rem;">
                <div class="d-flex align-items-center gap-3">
                    <div class="gkpi-ico" style="color: #0ea5e9; background: rgba(14,165,233,0.1);"><i class="bi bi-cloud-sun"></i></div>
                    <div>
                        <div class="gkpi-val">{{ $global_kpi['weather_signals'] ?? 0 }}</div>
                        <div class="gkpi-lbl">{{ __('dashboard.weather_signals') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- 4 -->
        <div class="col-md-4 col-lg-2">
            <div class="dc gkpi" style="border-left-color: #8b5cf6; padding: 1rem;">
                <div class="d-flex align-items-center gap-3">
                    <div class="gkpi-ico" style="color: #8b5cf6; background: rgba(139,92,246,0.1);"><i class="bi bi-newspaper"></i></div>
                    <div>
                        <div class="gkpi-val">{{ $global_kpi['news_signals'] ?? 0 }}</div>
                        <div class="gkpi-lbl">{{ __('dashboard.news_signals') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- 5 -->
        <div class="col-md-4 col-lg-2">
            <div class="dc gkpi" style="border-left-color: #f59e0b; padding: 1rem;">
                <div class="d-flex align-items-center gap-3">
                    <div class="gkpi-ico" style="color: #f59e0b; background: rgba(245,158,11,0.1);"><i class="bi bi-bar-chart-fill"></i></div>
                    <div>
                        <div class="gkpi-val">{{ number_format($global_kpi['avg_risk_score'] ?? 0, 1) }}</div>
                        <div class="gkpi-lbl">{{ __('dashboard.avg_risk_score') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- 6 -->
        <div class="col-md-4 col-lg-2">
            <div class="dc gkpi" style="border-left-color: #ef4444; padding: 1rem;">
                <div class="d-flex align-items-center gap-3">
                    <div class="gkpi-ico" style="color: #ef4444; background: rgba(239,68,68,0.1);"><i class="bi bi-exclamation-triangle-fill"></i></div>
                    <div>
                        <div class="gkpi-val">{{ $global_kpi['high_risk_countries'] ?? 0 }}</div>
                        <div class="gkpi-lbl">{{ __('dashboard.high_risk_countries') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ════ 5. COUNTRY INTELLIGENCE PANEL ════════════════════════════════ --}}
<div class="mb-4">
    <div class="shdr mb-2">
        <i class="bi bi-list-columns-reverse"></i><h6 id="sec-country-intel">{{ __('dashboard.country_panel') }} — {{ $kpi['country_name'] ?? 'N/A' }}</h6>
    </div>
    <div class="dc p-0">
        <div class="d-flex w-100 flex-nowrap" style="overflow-x: auto;">
            <!-- 1 -->
            <div class="ck-item flex-fill">
                <div class="ck-sub">{{ __('countries.country') }}</div>
                <div id="cp-country" class="ck-val">{{ $kpi['country_name'] ?? 'N/A' }}</div>
                <div id="cp-region" class="ck-na">{{ $kpi['region'] ?? 'N/A' }}</div>
            </div>
            <!-- 2 -->
            <div class="ck-item flex-fill">
                <div class="ck-sub">{{ __('countries.capital') }}</div>
                <div id="cp-capital" class="ck-val">{{ $kpi['capital_city'] ?? 'N/A' }}</div>
                <div class="ck-na">{{ __('countries.capital') }}</div>
            </div>
            <!-- 3 -->
            <div class="ck-item flex-fill">
                <div class="ck-sub">{{ __('comparison.gdp') }}</div>
                <div id="cp-gdp" class="ck-val">{{ $kpi['gdp_formatted'] ?? 'N/A' }}</div>
                <div class="ck-na">—</div>
            </div>
            <!-- 4 -->
            <div class="ck-item flex-fill">
                <div class="ck-sub">{{ __('comparison.inflation') }}</div>
                <div id="cp-inflation" class="ck-val">{{ $kpi['inflation_formatted'] ?? 'N/A' }}</div>
                <div class="ck-na">—</div>
            </div>
            <!-- 5 -->
            <div class="ck-item flex-fill">
                <div class="ck-sub">{{ __('dashboard.population') ?? 'Population' }}</div>
                <div id="cp-population" class="ck-val">{{ $kpi['population_formatted'] ?? 'N/A' }}</div>
                <div class="ck-na">—</div>
            </div>
            <!-- 6 -->
            <div class="ck-item flex-fill">
                <div class="ck-sub">{{ __('countries.currency') }}</div>
                <div id="cp-currency" class="ck-val">{{ $kpi['currency_code'] ?? 'N/A' }}</div>
                <div id="cp-currname" class="ck-na">{{ $kpi['currency_name'] ?? 'N/A' }}</div>
            </div>
            <!-- 7 -->
            <div class="ck-item flex-fill">
                <div class="ck-sub">{{ __('comparison.exchange_rate') }}</div>
                <div id="cp-exchange" class="ck-val">{{ !empty($kpi['latest_rate']) ? number_format($kpi['latest_rate'], 4) : 'N/A' }}</div>
                <div id="cp-exchcode" class="ck-na">{{ $kpi['rate_currency'] ?? 'N/A' }}</div>
            </div>
            <!-- 8 -->
            <div class="ck-item flex-fill">
                <div class="ck-sub">{{ __('weather.condition') }}</div>
                <div id="cp-weather-icon" class="ck-val" style="font-size:1.3rem;">{{ $kpi['weather_icon'] ?? '🌐' }}</div>
                <div id="cp-weather-cond" class="ck-na" style="text-transform:uppercase;">{{ $kpi['weather_condition'] ?? 'N/A' }}</div>
            </div>
        </div>
    </div>
    <div style="font-size:0.65rem; color:var(--muted); margin-top:0.5rem; margin-left:0.5rem;">
        <i class="bi bi-info-circle"></i> GDP, Inflation, and Population are not stored in this system's database schema. Values shown are from available data only.
    </div>
</div>

{{-- ════ 6. RISK SCORE ENGINE ════════════════════════════════════════ --}}
<div class="mb-4">
    <div class="shdr mb-2 d-flex justify-content-between">
        <div>
            <i class="bi bi-shield-exclamation"></i><h6>{{ __('dashboard.risk_engine') }}</h6>
        </div>
        <div style="font-size:0.65rem; color:var(--muted);">
            0-30 Low · 31-70 Medium · 71-100 High
        </div>
    </div>
    <div class="row g-3">
        <!-- Classification -->
        <div class="col-lg-3">
            <div class="dc h-100 d-flex flex-column align-items-center justify-content-center">
                <div class="slbl mb-4 text-center">{{ __('dashboard.risk_classification') }}</div>
                @php
                    $lvl = $risk_score['risk_level'] ?? 'LOW';
                    $rcls = $lvl==='HIGH' ? 'risk-high' : ($lvl==='MEDIUM' ? 'risk-medium' : 'risk-low');
                    $bgClass = $lvl==='HIGH' ? 'bg-danger' : ($lvl==='MEDIUM' ? 'bg-warning' : 'bg-success');
                    $textColor = $lvl==='MEDIUM' ? 'text-dark' : 'text-white';
                @endphp
                <div id="rs-gauge" class="rg {{ $rcls }}">
                    <div id="rs-val" class="rg-n">{{ $risk_score['total_score'] ?? 0 }}</div>
                    <div id="rs-lvl" class="rg-l">{{ $lvl }}</div>
                </div>
                <div id="rs-badge" class="badge {{ $bgClass }} {{ $textColor }} px-3 py-2 mt-2" style="font-size:0.8rem; font-weight:700;">
                    {{ $lvl }} RISK
                </div>
                <div class="w-100 d-flex justify-content-between mt-auto pt-3 border-top" style="font-size:0.7rem; color:var(--muted);">
                    <span>{{ __('dashboard.total_score') }}</span>
                    <span id="rs-footer" style="font-weight:700; color:var(--txt);">{{ $risk_score['total_score'] ?? 0 }} / 100</span>
                </div>
            </div>
        </div>
        <!-- Breakdown -->
        <div class="col-lg-9">
            <div class="dc h-100">
                <div class="slbl mb-4">{{ __('dashboard.risk_score_breakdown') }}</div>
                <div class="d-flex flex-column justify-content-around h-100 gap-4" style="padding-bottom: 2rem;">
                    
                    <!-- Weather -->
                    <div>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <span style="font-size:0.85rem; font-weight:600; color:var(--txt);">
                                <i class="bi bi-cloud-sun text-primary me-2"></i> Weather Risk <span class="text-muted fw-normal" style="font-size:0.75rem;">(wind speed + extreme conditions)</span>
                            </span>
                            <span id="rb-weather-val" style="font-size:0.85rem; font-weight:800;">{{ $risk_score['weather_score'] ?? 0 }} / 25</span>
                        </div>
                        <div class="strack"><div id="rb-weather-bar" class="sfill" style="width:{{ (($risk_score['weather_score']??0)/25)*100 }}%; background:#3b82f6"></div></div>
                    </div>

                    <!-- Exchange Rate -->
                    <div>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <span style="font-size:0.85rem; font-weight:600; color:var(--txt);">
                                <i class="bi bi-currency-exchange text-warning me-2"></i> Exchange Rate Risk <span class="text-muted fw-normal" style="font-size:0.75rem;">(deviation from baseline)</span>
                            </span>
                            <span id="rb-exchange-val" style="font-size:0.85rem; font-weight:800;">{{ $risk_score['exchange_score'] ?? 0 }} / 25</span>
                        </div>
                        <div class="strack"><div id="rb-exchange-bar" class="sfill" style="width:{{ (($risk_score['exchange_score']??0)/25)*100 }}%; background:#f59e0b"></div></div>
                    </div>

                    <!-- News Sentiment -->
                    <div>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <span style="font-size:0.85rem; font-weight:600; color:var(--txt);">
                                <i class="bi bi-newspaper text-purple me-2" style="color:#8b5cf6"></i> News Sentiment Risk <span class="text-muted fw-normal" style="font-size:0.75rem;">(news volume = volatility proxy)</span>
                            </span>
                            <span id="rb-news-val" style="font-size:0.85rem; font-weight:800;">{{ $risk_score['news_score'] ?? 0 }} / 25</span>
                        </div>
                        <div class="strack"><div id="rb-news-bar" class="sfill" style="width:{{ (($risk_score['news_score']??0)/25)*100 }}%; background:#8b5cf6"></div></div>
                    </div>

                    <!-- Inflation Risk -->
                    <div>
                        <div class="d-flex justify-content-between align-items-end mb-2">
                            <span style="font-size:0.85rem; font-weight:600; color:var(--txt);">
                                <i class="bi bi-graph-up-arrow text-success me-2"></i> Inflation Risk <span class="text-muted fw-normal" style="font-size:0.75rem;">(economic stability factor)</span>
                            </span>
                            <span id="rb-port-val" style="font-size:0.85rem; font-weight:800;">{{ $risk_score['inflation_score'] ?? 0 }} / 25</span>
                        </div>
                        <div class="strack"><div id="rb-port-bar" class="sfill" style="width:{{ (($risk_score['inflation_score']??0)/25)*100 }}%; background:#10b981"></div></div>
                    </div>

                </div>
                <div class="w-100 d-flex justify-content-between mt-auto pt-3 border-top" style="font-size:0.8rem; font-weight:700;">
                    <span>{{ __('dashboard.total_score') }}</span>
                    <span id="rb-footer-val" style="color:{{ $lvl==='HIGH'?'var(--hi)':($lvl==='MEDIUM'?'var(--med)':'var(--low)') }};">{{ $risk_score['total_score'] ?? 0 }} / 100 — {{ $lvl }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ════ 7. WEATHER MONITORING ════════════════════════════════════════ --}}
<div class="mb-4">
    <div class="shdr mb-2">
        <i class="bi bi-cloud-rain"></i><h6>{{ __('weather.title') }}</h6>
    </div>
    <div class="row g-3">
        <!-- Condition -->
        <div class="col-md-3">
            <div class="dc h-100">
                <div class="slbl mb-3">{{ __('weather.condition') }}</div>
                <div class="d-flex align-items-center gap-3">
                    <div id="wm-icon" style="font-size:2rem; line-height:1">{{ $kpi['weather_icon'] ?? '🌐' }}</div>
                    <div>
                        <div id="wm-cond" style="font-size:1.1rem; font-weight:800; color:var(--txt)">{{ $kpi['weather_condition'] ?? 'N/A' }}</div>
                        <div id="wm-cond-sub" class="text-muted" style="font-size:0.7rem; font-style:italic;">{{ strtolower($kpi['weather_condition'] ?? 'N/A') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Temperature -->
        <div class="col-md-3">
            <div class="dc h-100">
                <div class="slbl mb-3">{{ __('weather.temperature') }}</div>
                <div id="wm-temp" style="font-size:1.6rem; font-weight:800; color:var(--txt); line-height:1; margin-bottom: 0.25rem;">
                    {{ $kpi['temperature'] ?? '--' }}°C
                </div>
                <div style="font-size:0.7rem; color:var(--muted);">
                    <i class="bi bi-clock me-1"></i> <span id="wm-time">{{ $kpi['observation_time'] ?? now()->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>
        <!-- Humidity -->
        <div class="col-md-3">
            <div class="dc h-100">
                <div class="slbl mb-3">{{ __('weather.humidity') }}</div>
                <div id="wm-hum" style="font-size:1.6rem; font-weight:800; color:var(--txt); line-height:1;">
                    {{ $kpi['humidity'] ?? '--' }}%
                </div>
            </div>
        </div>
        <!-- Wind Speed -->
        <div class="col-md-3">
            <div class="dc h-100">
                <div class="slbl mb-3">{{ __('weather.wind_speed') }}</div>
                <div id="wm-wind" style="font-size:1.6rem; font-weight:800; color:var(--txt); line-height:1; margin-bottom: 0.25rem;">
                    {{ $kpi['wind_speed'] ?? '--' }} km/h
                </div>
                <div id="wm-wind-badge" class="badge {{ ((float)($kpi['wind_speed'] ?? 0) > 50) ? 'bg-danger' : 'bg-success' }}" style="font-size:0.7rem;">
                    <i class="bi {{ ((float)($kpi['wind_speed'] ?? 0) > 50) ? 'bi-exclamation-triangle' : 'bi-check-circle' }}"></i> 
                    {{ ((float)($kpi['wind_speed'] ?? 0) > 50) ? __('weather.severe_alert_title') : __('weather.impact_low') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ════ 8. CURRENCY INTELLIGENCE ═══════════════════════════════════ --}}
<div class="mb-4">
    <div class="shdr mb-2">
        <i class="bi bi-currency-exchange"></i><h6>{{ __('sidebar.currency_impact') }}</h6>
    </div>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="dc h-100">
                <div class="slbl mb-3">{{ __('dashboard.currency_trend') ?? 'Currency Trend' }}</div>
                <div class="chart-w" style="height:220px">
                    <canvas id="currency-chart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="dc h-100">
                <div class="slbl mb-3">{{ __('dashboard.recent_exchange') ?? 'Recent Exchange Rates' }}</div>
                <div class="d-flex justify-content-between align-items-center p-3 rounded" style="background:#f8fafc; border:1px solid #e2e8f0;">
                    <div>
                        <div style="font-size:0.85rem; font-weight:700;">USD &rarr; <span id="ce-cur">{{ $kpi['rate_currency'] ?? 'N/A' }}</span></div>
                        <div id="ce-date" style="font-size:0.65rem; color:var(--muted);">{{ $kpi['rate_date'] ?? now()->format('Y-m-d H:i:s') }}</div>
                    </div>
                    <div id="ce-rate" style="font-size:1.2rem; font-weight:800; color:var(--pri);">
                        {{ !empty($kpi['latest_rate']) ? number_format($kpi['latest_rate'], 4) : '--' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ════ 9. DATA VISUALIZATION DASHBOARD ════════════════════════════ --}}
<div class="mb-4">
    <div class="shdr mb-2">
        <i class="bi bi-bar-chart"></i><h6>{{ __('dashboard.data_visualization') }}</h6>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="dc">
                <div class="slbl mb-3">{{ __('dashboard.weather_trend') ?? 'Weather Trend' }}</div>
                <div class="chart-w" style="height:250px"><canvas id="weather-chart"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="dc">
                <div class="slbl mb-3">{{ __('dashboard.currency_trend_bar') ?? 'Currency Trend — Exchange Rate' }}</div>
                <div class="chart-w" style="height:250px"><canvas id="currency-bar-chart"></canvas></div>
            </div>
        </div>
    </div>
</div>

{{-- News & Analysis Intelligence --}}
<div class="mb-4">
    <div class="shdr mb-2">
        <i class="bi bi-newspaper"></i><h6>Recent News & Analysis Intelligence</h6>
    </div>
    <div class="dc">
        <div id="news-list" style="max-height:450px; overflow-y:auto; padding-right:10px;">
            @forelse($news as $n)
            @php
                $isAnalysis = is_object($n) && !empty($n->is_analysis);
                $title = is_object($n) ? $n->title : ($n['title'] ?? '');
                $desc = is_object($n) ? $n->description : ($n['description'] ?? '');
                $source = is_object($n) ? $n->source : ($n['source'] ?? '');
                $url = is_object($n) ? ($n->article_url ?: $n->url) : ($n['article_url'] ?? $n['url'] ?? '#');
                $pubAt = is_object($n) ? ($n->published_at ? (\Carbon\Carbon::parse($n->published_at)->format('d M Y')) : '') : '';
                $cat = is_object($n) ? ($n->category ?? null) : null;

                $content = strtolower($title . ' ' . $desc);
                $sentiment = 'Neutral';
                $badgeClass = 'bg-secondary';
                
                if (preg_match('/\b(growth|boost|success|improve|positive|profit|gain|surge|up)\b/', $content)) {
                    $sentiment = 'Positive';
                    $badgeClass = 'bg-success';
                } elseif (preg_match('/\b(disrupt|delay|risk|fall|drop|negative|loss|decline|crisis|warning|down)\b/', $content)) {
                    $sentiment = 'Negative';
                    $badgeClass = 'bg-danger';
                }
            @endphp
            <div class="ni mb-3 p-3 border rounded shadow-sm {{ $isAnalysis ? 'bg-primary-subtle border-primary-subtle' : '' }}">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 style="font-weight:700; margin-bottom:0; font-size:0.95rem;">
                        @if($isAnalysis)
                            <i class="bi bi-file-earmark-text text-primary me-1"></i>
                        @endif
                        {{ $title }}
                    </h6>
                    @if($isAnalysis)
                        <span class="badge bg-primary ms-2" style="font-size:0.7rem; white-space:nowrap;">
                            Artikel Analisis @if($cat) ({{ $cat }}) @endif
                        </span>
                    @else
                        <span class="badge {{ $badgeClass }} ms-2" style="font-size:0.7rem; white-space:nowrap;">{{ $sentiment }}</span>
                    @endif
                </div>
                <div class="text-muted mb-2" style="font-size:0.8rem;">
                    <i class="bi bi-clock me-1"></i>{{ $pubAt }} &bull; <i class="bi bi-building me-1"></i>{{ $source }}
                </div>
                <p class="mb-2 text-muted" style="font-size:0.85rem; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                    {{ $desc }}
                </p>
                <a href="{{ $url }}" @if(!$isAnalysis) target="_blank" @endif class="btn btn-sm {{ $isAnalysis ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $isAnalysis ? 'Baca Artikel' : __('buttons.read') }}
                    <i class="bi {{ $isAnalysis ? 'bi-arrow-right' : 'bi-box-arrow-up-right' }} ms-1"></i>
                </a>
            </div>
            @empty
            <div class="alert alert-info" style="font-size:0.85rem">{{ __('messages.no_news') }}</div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let mapData = @json($map_data ?? []);
let currentCountryName = @json($kpi['country_name'] ?? '');

let intelMap;
let intelMarkers = [];

function initMaps() {
    intelMap = L.map('intel-map').setView([20, 0], 2);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(intelMap);

    renderIntelMarkers(mapData);
    
    // Fix Leaflet blank render issue
    setTimeout(() => {
        if (intelMap) intelMap.invalidateSize();
    }, 500);
}

function renderIntelMarkers(data) {
    intelMarkers.forEach(m => intelMap.removeLayer(m));
    intelMarkers = [];
    
    data.forEach(c => {
        if (!c.latitude || !c.longitude) return;
        let color = c.risk_level === 'HIGH' ? '#dc2626' : (c.risk_level === 'MEDIUM' ? '#d97706' : '#16a34a');
        
        let markerHtml = `<div style="background:${color}; width:16px; height:16px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 4px rgba(0,0,0,0.4);"></div>`;
        if (c.weather_icon && c.weather_icon !== '🌐') {
            markerHtml = `<div style="position:relative;">
                <div style="background:${color}; width:20px; height:20px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 4px rgba(0,0,0,0.4);"></div>
                <div style="position:absolute; top:-12px; left:-5px; font-size:1.2rem; text-shadow:0 1px 2px rgba(0,0,0,0.5);">${c.weather_icon}</div>
            </div>`;
        }
        
        let icon = L.divIcon({ html: markerHtml, className: 'leaflet-div-icon', iconSize: [20,20], iconAnchor: [10,10] });
        
        let popup = `
            <div style="font-size:0.8rem; font-family:inherit;">
                <div style="font-weight:bold;font-size:1rem;margin-bottom:5px"><i class="bi bi-asterisk" style="font-size:0.6rem"></i> ${c.country_name}</div>
                <div style="color:#64748b; font-size:0.7rem; margin-bottom:8px;">Asia - ${c.capital_city || 'N/A'}</div>
                <table style="width:100%; font-size:0.75rem;">
                    <tr><td style="color:#64748b; padding-bottom:3px;">Risk Score</td><td style="text-align:right; font-weight:700; color:${color}">${c.total_score} / 100</td></tr>
                    <tr><td style="color:#64748b; padding-bottom:3px;">Risk Level</td><td style="text-align:right; font-weight:700;">${c.risk_level}</td></tr>
                    <tr><td style="color:#64748b; padding-bottom:3px;">Weather</td><td style="text-align:right;">${c.weather_condition || 'N/A'} ${c.temperature ? c.temperature+'°C' : ''}</td></tr>
                    <tr><td style="color:#64748b; padding-bottom:3px;">Currency</td><td style="text-align:right;">${c.currency_code || 'N/A'}</td></tr>
                    <tr><td style="color:#64748b; padding-bottom:3px;">Exchange Rate</td><td style="text-align:right;">${c.exchange_rate ? parseFloat(c.exchange_rate).toFixed(4) : 'N/A'}</td></tr>
                    <tr><td style="color:#64748b; padding-bottom:3px;">Ports</td><td style="text-align:right;">${c.port_count}</td></tr>
                    <tr><td style="color:#64748b; padding-bottom:3px;">News Signals</td><td style="text-align:right;">${c.news_count}</td></tr>
                </table>
            </div>
        `;
        let marker = L.marker([c.latitude, c.longitude], {icon}).bindPopup(popup).addTo(intelMap);
        intelMarkers.push(marker);
    });

    // Auto fit bounds
    if (intelMarkers.length > 1) {
        let group = new L.featureGroup(intelMarkers);
        intelMap.fitBounds(group.getBounds());
    } else if (intelMarkers.length === 1) {
        intelMap.setView(intelMarkers[0].getLatLng(), 4);
    }
}

// Chart Objects
window.currencyChart = null;
window.currencyBarChart = null;
window.weatherChart = null;

const chartOpts = { responsive: true, maintainAspectRatio: false, plugins:{ legend:{display:false} } };

function renderCharts(trendData = {}, kpi = {}) {
    const {
        exchange_trend = null,
        weather_trend = null,
        gdp_trend = null,
        inflation_trend = null
    } = trendData || {};

    console.log('renderCharts input', {
        exchange_trend,
        weather_trend,
        gdp_trend,
        inflation_trend,
        kpi
    });

    // 1. Currency Line Chart
    let cxCurrency = document.getElementById('currency-chart');
    if (cxCurrency) {
        if (window.currencyChart) window.currencyChart.destroy();
        
        let labels = exchange_trend?.labels || [];
        let values = exchange_trend?.values || [];
        
        if (labels.length <= 1) {
            let val = values.length ? values[0] : (kpi.latest_rate ? parseFloat(kpi.latest_rate) : 0);
            labels = ['Previous', labels.length ? labels[0] : 'Current'];
            values = [val, val];
        }

        window.currencyChart = new Chart(cxCurrency, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Exchange Rate (' + (kpi.rate_currency || '') + ')',
                    data: values,
                    borderColor: '#1d4ed8', backgroundColor: 'rgba(29,78,216,0.1)', fill: false, tension: 0.1, pointRadius: 3
                }]
            },
            options: { ...chartOpts, plugins: { legend: { display: true, position: 'top', labels: { boxWidth: 10 } } }, scales: { y: { grid: { borderDash: [2, 4] } }, x: { grid: { display: false } } } }
        });
    }
    
    // 2. Currency Bar Chart
    let cxCurrencyBar = document.getElementById('currency-bar-chart');
    if (cxCurrencyBar) {
        if (window.currencyBarChart) window.currencyBarChart.destroy();
        
        let labels = exchange_trend?.labels || [];
        let values = exchange_trend?.values || [];
        
        if (labels.length === 0) {
            labels = ['Current'];
            values = [kpi.latest_rate ? parseFloat(kpi.latest_rate) : 0];
        }

        let currCode = kpi.rate_currency || exchange_trend?.currency || 'USD';

        window.currencyBarChart = new Chart(cxCurrencyBar, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Exchange Rate (' + currCode + ')',
                    data: values,
                    backgroundColor: '#3b82f6',
                    hoverBackgroundColor: '#1d4ed8',
                    borderRadius: 6,
                    maxBarThickness: 38,
                    categoryPercentage: 0.6,
                    barPercentage: 0.7
                }]
            },
            options: {
                ...chartOpts,
                plugins: {
                    legend: { display: true, position: 'top', labels: { boxWidth: 10 } }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        grid: { borderDash: [2, 4] },
                        ticks: {
                            callback: function(val) {
                                return val >= 100 ? val.toFixed(0) : val.toFixed(2);
                            }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 3. Weather Trend Chart
    let cxWeather = document.getElementById('weather-chart');
    if (cxWeather) {
        if (window.weatherChart) window.weatherChart.destroy();
        
        let labels = weather_trend?.labels || [];
        let temp = weather_trend?.temperature || [];
        let hum = weather_trend?.humidity || [];

        window.weatherChart = new Chart(cxWeather, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Temperature (°C)',
                        data: temp,
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.08)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#ef4444'
                    },
                    {
                        label: 'Humidity (%)',
                        data: hum,
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14, 165, 233, 0.08)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#0ea5e9'
                    }
                ]
            },
            options: {
                ...chartOpts,
                plugins: {
                    legend: { display: true, position: 'top', labels: { boxWidth: 10, usePointStyle: true } }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        grid: { borderDash: [2, 4] },
                        ticks: {
                            callback: function(val) {
                                return val.toFixed(1);
                            }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
}

// ── Highlight a specific marker on the map ──────────────────────
let highlightedMarker = null;

function highlightMarker(cid) {
    // Reset any previous highlight
    if (highlightedMarker) {
        try {
            let prev = mapData.find(c => c.id == highlightedMarker);
            if (prev) resetMarkerStyle(prev);
        } catch(e) {}
        highlightedMarker = null;
    }

    let countryRow = mapData.find(c => c.id == cid);
    if (!countryRow || !countryRow.latitude) return;

    // Find the Leaflet marker object matching this country
    intelMarkers.forEach(m => {
        let latlng = m.getLatLng();
        if (
            Math.abs(latlng.lat - countryRow.latitude) < 0.001 &&
            Math.abs(latlng.lng - countryRow.longitude) < 0.001
        ) {
            // Replace icon with a larger, pulsing highlighted version
            let color = countryRow.risk_level === 'HIGH' ? '#dc2626'
                      : (countryRow.risk_level === 'MEDIUM' ? '#d97706' : '#16a34a');

            let hlHtml = `
                <div style="position:relative;">
                    <div style="
                        background:${color};
                        width:26px; height:26px;
                        border-radius:50%;
                        border:3px solid #fff;
                        box-shadow:0 0 0 3px ${color}55, 0 0 12px rgba(0,0,0,0.35);
                        animation:pulse-marker 1.4s infinite;
                    "></div>
                </div>`;

            m.setIcon(L.divIcon({
                html: hlHtml,
                className: 'leaflet-div-icon',
                iconSize: [26, 26],
                iconAnchor: [13, 13]
            }));

            // Pan + zoom to country
            intelMap.setView([countryRow.latitude, countryRow.longitude], 5, { animate: true });

            // Open the popup
            m.openPopup();

            highlightedMarker = cid;
        }
    });
}

function resetMarkerStyle(c) {
    if (!c || !c.latitude) return;
    let color = c.risk_level === 'HIGH' ? '#dc2626'
              : (c.risk_level === 'MEDIUM' ? '#d97706' : '#16a34a');

    let markerHtml = `<div style="background:${color}; width:16px; height:16px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 4px rgba(0,0,0,0.4);"></div>`;
    if (c.weather_icon && c.weather_icon !== '🌐') {
        markerHtml = `<div style="position:relative;">
            <div style="background:${color}; width:20px; height:20px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 4px rgba(0,0,0,0.4);"></div>
            <div style="position:absolute; top:-12px; left:-5px; font-size:1.2rem; text-shadow:0 1px 2px rgba(0,0,0,0.5);">${c.weather_icon}</div>
        </div>`;
    }

    intelMarkers.forEach(m => {
        let latlng = m.getLatLng();
        if (
            Math.abs(latlng.lat - c.latitude) < 0.001 &&
            Math.abs(latlng.lng - c.longitude) < 0.001
        ) {
            m.setIcon(L.divIcon({
                html: markerHtml,
                className: 'leaflet-div-icon',
                iconSize: [20, 20],
                iconAnchor: [10, 10]
            }));
        }
    });
}

// ── Expose the full widget-refresh as a named function ───────────
function loadCountryData(cid) {
    if (!cid) return;

    let ov = document.getElementById('ov');
    if (ov) ov.classList.add('on');

    fetch(`{{ route('dashboard.country-data') }}?country_id=${cid}`)
        .then(res => res.json())
        .then(data => {
            // Header
            if (data.kpi) {
                currentCountryName = data.kpi.country_name || '';
                if (document.getElementById('sec-country-intel')) {
                    document.getElementById('sec-country-intel').textContent = '{{ __('dashboard.country_panel') }} — ' + currentCountryName;
                }

                let hdrFlag = document.getElementById('hdr-flag');
                if (hdrFlag) {
                    hdrFlag.src = data.kpi.flag_url || '';
                    hdrFlag.style.display = data.kpi.flag_url ? 'inline-block' : 'none';
                }
                let hdrRegion = document.getElementById('hdr-region');
                if (hdrRegion) hdrRegion.textContent = data.kpi.region || '';

                // Panel
                if (document.getElementById('cp-country')) document.getElementById('cp-country').textContent = data.kpi.country_name || 'N/A';
                if (document.getElementById('cp-region')) document.getElementById('cp-region').textContent = data.kpi.region || 'N/A';
                if (document.getElementById('cp-capital')) document.getElementById('cp-capital').textContent = data.kpi.capital_city || 'N/A';
                if (document.getElementById('cp-gdp')) document.getElementById('cp-gdp').textContent = data.kpi.gdp_formatted || 'N/A';
                if (document.getElementById('cp-inflation')) document.getElementById('cp-inflation').textContent = data.kpi.inflation_formatted || 'N/A';
                if (document.getElementById('cp-population')) document.getElementById('cp-population').textContent = data.kpi.population_formatted || 'N/A';
                if (document.getElementById('cp-currency')) document.getElementById('cp-currency').textContent = data.kpi.currency_code || 'N/A';
                if (document.getElementById('cp-currname')) document.getElementById('cp-currname').textContent = data.kpi.currency_name || 'N/A';
                if (document.getElementById('cp-exchange')) document.getElementById('cp-exchange').textContent = data.kpi.latest_rate ? parseFloat(data.kpi.latest_rate).toFixed(4) : 'N/A';
                if (document.getElementById('cp-exchcode')) document.getElementById('cp-exchcode').textContent = data.kpi.rate_currency || 'N/A';
                if (document.getElementById('cp-weather-icon')) document.getElementById('cp-weather-icon').textContent = data.kpi.weather_icon || '🌐';
                if (document.getElementById('cp-weather-cond')) document.getElementById('cp-weather-cond').textContent = data.kpi.weather_condition || 'N/A';
            }

            // Risk
            if (data.risk_score) {
                if (document.getElementById('rs-val')) document.getElementById('rs-val').textContent = data.risk_score.total_score;
                let lvl = data.risk_score.risk_level;
                if (document.getElementById('rs-lvl')) document.getElementById('rs-lvl').textContent = lvl;
                if (document.getElementById('rs-footer')) document.getElementById('rs-footer').textContent = data.risk_score.total_score + ' / 100';

                let rg = document.getElementById('rs-gauge');
                if (rg) rg.className = 'rg ' + (lvl==='HIGH'?'risk-high':(lvl==='MEDIUM'?'risk-medium':'risk-low'));

                let badge = document.getElementById('rs-badge');
                if (badge) {
                    badge.textContent = lvl + ' RISK';
                    badge.className = 'badge px-3 py-2 mt-2 ' + (lvl==='HIGH'?'bg-danger':(lvl==='MEDIUM'?'bg-warning text-dark':'bg-success text-white'));
                }

                let footer2 = document.getElementById('rb-footer-val');
                if (footer2) {
                    footer2.textContent = data.risk_score.total_score + ' / 100 — ' + lvl;
                    footer2.style.color = (lvl==='HIGH'?'var(--hi)':(lvl==='MEDIUM'?'var(--med)':'var(--low)'));
                }

                let bWeather = data.risk_score.weather_score || 0;
                let bExch    = data.risk_score.exchange_score || 0;
                let bNews    = data.risk_score.news_score || 0;
                let bInfl    = data.risk_score.inflation_score || 0;

                if (document.getElementById('rb-weather-val')) document.getElementById('rb-weather-val').textContent = bWeather+' / 25';
                if (document.getElementById('rb-weather-bar')) document.getElementById('rb-weather-bar').style.width = ((bWeather/25)*100)+'%';
                if (document.getElementById('rb-exchange-val')) document.getElementById('rb-exchange-val').textContent = bExch+' / 25';
                if (document.getElementById('rb-exchange-bar')) document.getElementById('rb-exchange-bar').style.width = ((bExch/25)*100)+'%';
                if (document.getElementById('rb-news-val')) document.getElementById('rb-news-val').textContent = bNews+' / 25';
                if (document.getElementById('rb-news-bar')) document.getElementById('rb-news-bar').style.width = ((bNews/25)*100)+'%';
                if (document.getElementById('rb-port-val')) document.getElementById('rb-port-val').textContent = bInfl+' / 25';
                if (document.getElementById('rb-port-bar')) document.getElementById('rb-port-bar').style.width = ((bInfl/25)*100)+'%';
            }

            // Weather
            if (data.weather) {
                if (document.getElementById('wm-icon')) document.getElementById('wm-icon').textContent = data.kpi?.weather_icon || '🌐';
                if (document.getElementById('wm-cond')) document.getElementById('wm-cond').textContent = data.weather.weather_condition || 'N/A';
                if (document.getElementById('wm-cond-sub')) document.getElementById('wm-cond-sub').textContent = (data.weather.weather_condition || 'N/A').toLowerCase();
                if (document.getElementById('wm-temp')) document.getElementById('wm-temp').textContent = (data.weather.temperature || '--') + '°C';
                if (document.getElementById('wm-time')) document.getElementById('wm-time').textContent = data.kpi?.observation_time || '';
                if (document.getElementById('wm-hum')) document.getElementById('wm-hum').textContent = (data.weather.humidity || '--') + '%';

                let ws = data.weather.wind_speed;
                if (document.getElementById('wm-wind')) document.getElementById('wm-wind').textContent = (ws || '--') + ' km/h';
                let wbadge = document.getElementById('wm-wind-badge');
                if (wbadge) {
                    if (ws > 50) {
                        wbadge.className = 'badge bg-danger';
                        wbadge.innerHTML = '<i class="bi bi-exclamation-triangle"></i> {{ __('weather.severe_alerts') }}';
                    } else {
                        wbadge.className = 'badge bg-success';
                        wbadge.innerHTML = '<i class="bi bi-check-circle"></i> {{ __('weather.impact_low') }}';
                    }
                }
            }

            // Currency
            if (data.kpi && data.kpi.latest_rate) {
                if (document.getElementById('ce-rate')) document.getElementById('ce-rate').textContent = parseFloat(data.kpi.latest_rate).toFixed(4);
                if (document.getElementById('ce-cur')) document.getElementById('ce-cur').textContent = data.kpi.rate_currency || '';
                if (document.getElementById('ce-date')) document.getElementById('ce-date').textContent = data.kpi.rate_date || '';
            }

            // News & Analysis
            let nl = document.getElementById('news-list');
            if (nl) {
                if (data.news && data.news.length > 0) {
                    nl.innerHTML = data.news.map(n => {
                        let isAnalysis = !!n.is_analysis;
                        let content = ((n.title || '') + ' ' + (n.description || '')).toLowerCase();
                        let sentiment = 'Neutral';
                        let badgeClass = 'bg-secondary';
                        if (/\b(growth|boost|success|improve|positive|profit|gain|surge|up)\b/.test(content)) {
                            sentiment = 'Positive'; badgeClass = 'bg-success';
                        } else if (/\b(disrupt|delay|risk|fall|drop|negative|loss|decline|crisis|warning|down)\b/.test(content)) {
                            sentiment = 'Negative'; badgeClass = 'bg-danger';
                        }

                        let badgeHtml = isAnalysis
                            ? `<span class="badge bg-primary ms-2" style="font-size:0.7rem; white-space:nowrap;">Artikel Analisis ${n.category ? '(' + n.category + ')' : ''}</span>`
                            : `<span class="badge ${badgeClass} ms-2" style="font-size:0.7rem; white-space:nowrap;">${sentiment}</span>`;

                        let readUrl = n.article_url || n.url || '#';
                        let targetAttr = isAnalysis ? '' : 'target="_blank" rel="noopener noreferrer"';
                        let btnText = isAnalysis ? 'Baca Artikel' : '{{ __("buttons.read") }}';
                        let btnClass = isAnalysis ? 'btn-primary' : 'btn-outline-primary';
                        let btnIcon = isAnalysis ? 'bi-arrow-right' : 'bi-box-arrow-up-right';

                        return `
                        <div class="ni mb-3 p-3 border rounded shadow-sm ${isAnalysis ? 'bg-primary-subtle border-primary-subtle' : ''}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 style="font-weight:700; margin-bottom:0; font-size:0.95rem;">
                                    ${isAnalysis ? '<i class="bi bi-file-earmark-text text-primary me-1"></i>' : ''}
                                    ${n.title}
                                </h6>
                                ${badgeHtml}
                            </div>
                            <div class="text-muted mb-2" style="font-size:0.8rem;">
                                <i class="bi bi-clock me-1"></i>${n.published_at || ''} &bull; <i class="bi bi-building me-1"></i>${n.source || 'News'}
                            </div>
                            <p class="mb-2 text-muted" style="font-size:0.85rem; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                                ${n.description || ''}
                            </p>
                            ${readUrl
                                ? `<a href="${readUrl}" ${targetAttr} class="btn btn-sm ${btnClass}">${btnText} <i class="bi ${btnIcon} ms-1"></i></a>`
                                : ''
                            }
                        </div>`;
                    }).join('');
                } else {
                    nl.innerHTML = '<div class="alert alert-info" style="font-size:0.85rem">{{ __("messages.no_news") }}</div>';
                }
            }

            // Charts
            renderCharts({
                exchange_trend: data.exchange_trend,
                weather_trend:  data.weather_trend
            }, data.kpi || {});

            // Map — highlight + zoom
            if (intelMap) {
                highlightMarker(cid);
            }

            if (ov) ov.classList.remove('on');
        })
        .catch(err => {
            console.error(err);
            if (ov) ov.classList.remove('on');
        });
}

document.addEventListener('DOMContentLoaded', function() {
    initMaps();

    // Initial Render of charts using page-load PHP vars
    renderCharts({
        exchange_trend: @json($exchange_trend ?? null),
        weather_trend:  @json($weather_trend ?? null)
    }, @json($kpi ?? (object)[]));

    // ── Wire up the country dropdown ─────────────────────────────
    let countrySel = document.getElementById('country-sel');
    if (countrySel) {
        countrySel.addEventListener('change', function() {
            loadCountryData(this.value);
            // Keep hidden fav form input in sync
            const favInput = document.getElementById('fav-country-id');
            if (favInput) favInput.value = this.value;
        });
    }

    // ── Auto-select country from ?country_id= query parameter ────
    // This fires when navigated from the Countries page
    const urlParams = new URLSearchParams(window.location.search);
    const qCountryId = urlParams.get('country_id');

    if (qCountryId && countrySel) {
        // Set dropdown to match the requested country
        let opt = countrySel.querySelector(`option[value="${qCountryId}"]`);
        if (opt) {
            countrySel.value = qCountryId;

            // Sync the favorite form hidden input too
            const favInput = document.getElementById('fav-country-id');
            if (favInput) favInput.value = qCountryId;

            // Wait for Leaflet map markers to be ready, then fire full refresh
            setTimeout(() => {
                loadCountryData(qCountryId);
            }, 600);
        }
    } else if (countrySel && countrySel.value) {
        // Highlight the server-selected country marker on initial load
        setTimeout(() => {
            highlightMarker(countrySel.value);
        }, 600);
    }
});
</script>
@endsection
