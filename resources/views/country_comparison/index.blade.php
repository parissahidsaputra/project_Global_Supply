@extends('layouts.app')

@section('content')
<div class="container-fluid pb-5">

    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="m-0"><i class="bi bi-arrow-left-right me-2 text-primary"></i>{{ __('comparison.title') }}</h2>
            <p class="text-muted mb-0 mt-1 small">{{ __('comparison.subtitle') }}</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 fs-6">
            <i class="bi bi-bar-chart-line me-1"></i> {{ __('app.intel_analysis') }}
        </span>
    </div>

    {{-- Filter Section --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
        <div class="card-body p-4">
            <form id="compare-form" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold">{{ __('comparison.country_a') }}</label>
                    <select id="country_a" name="country_a" class="form-select" required>
                        <option value="">{{ __('comparison.select_country') }}</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 text-center d-flex align-items-end justify-content-center pb-1">
                    <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                        <span class="text-white fw-bold small">VS</span>
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold">{{ __('comparison.country_b') }}</label>
                    <select id="country_b" name="country_b" class="form-select" required>
                        <option value="">{{ __('comparison.select_country') }}</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 mt-4 text-center">
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" id="compare-btn">
                        <i class="bi bi-arrow-repeat me-2 d-none spinner-icon"></i> {{ __('buttons.compare') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Result Section (Hidden initially) --}}
    <div id="result-section" style="display: none;">

        {{-- Hero Comparison Card --}}
        <div class="row mb-4">
            {{-- Country A Card --}}
            <div class="col-md-5">
                <div class="card shadow-sm border-0 h-100 text-center position-relative" style="border-radius: 16px;">
                    <button class="btn btn-sm position-absolute top-0 end-0 m-3 border-0 bg-transparent fav-toggle-btn" id="fav-btn-a" data-id="" title="Toggle Favorite">
                        <i class="bi bi-star fs-5 text-warning" id="fav-icon-a"></i>
                    </button>
                    <div class="card-body p-4">
                        <div class="fs-1 mb-2" id="flag-a"></div>
                        <h4 class="fw-bold mb-3" id="name-a"></h4>
                        <div class="mb-2"><span class="badge px-3 py-2 fs-6" id="level-a"></span></div>
                        <div class="text-muted">{{ __('comparison.score_label') }} : <span class="fw-bold fs-5 text-dark" id="score-a"></span></div>
                    </div>
                </div>
            </div>

            {{-- VS text --}}
            <div class="col-md-2 d-flex align-items-center justify-content-center">
                <div class="display-4 fw-bold text-muted opacity-50">VS</div>
            </div>

            {{-- Country B Card --}}
            <div class="col-md-5">
                <div class="card shadow-sm border-0 h-100 text-center position-relative" style="border-radius: 16px;">
                    <button class="btn btn-sm position-absolute top-0 end-0 m-3 border-0 bg-transparent fav-toggle-btn" id="fav-btn-b" data-id="" title="Toggle Favorite">
                        <i class="bi bi-star fs-5 text-warning" id="fav-icon-b"></i>
                    </button>
                    <div class="card-body p-4">
                        <div class="fs-1 mb-2" id="flag-b"></div>
                        <h4 class="fw-bold mb-3" id="name-b"></h4>
                        <div class="mb-2"><span class="badge px-3 py-2 fs-6" id="level-b"></span></div>
                        <div class="text-muted">{{ __('comparison.score_label') }} : <span class="fw-bold fs-5 text-dark" id="score-b"></span></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Risk Score Bar --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4 border-bottom pb-2">{{ __('comparison.overall_risk') }}</h5>

                <div class="row align-items-center mb-3">
                    <div class="col-md-2 fw-bold" id="bar-name-a"></div>
                    <div class="col-md-9">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="progress-a" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="col-md-1 fw-bold text-end" id="bar-val-a"></div>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-2 fw-bold" id="bar-name-b"></div>
                    <div class="col-md-9">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="progress-b" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="col-md-1 fw-bold text-end" id="bar-val-b"></div>
                </div>
            </div>
        </div>

        {{-- Comparison Metrics Table --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
            <div class="card-body p-0">
                <table class="table table-hover table-bordered mb-0" style="border-radius: 16px; overflow: hidden;">
                    <thead class="table-light">
                        <tr>
                            <th class="p-3" style="width: 33%">{{ __('comparison.metric') }}</th>
                            <th class="p-3 text-center" id="th-a" style="width: 33%">{{ __('comparison.country_a') }}</th>
                            <th class="p-3 text-center" id="th-b" style="width: 33%">{{ __('comparison.country_b') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td class="p-3 fw-bold text-muted">{{ __('comparison.gdp') }}</td><td class="p-3 text-center" id="gdp-a"></td><td class="p-3 text-center" id="gdp-b"></td></tr>
                        <tr><td class="p-3 fw-bold text-muted">{{ __('comparison.inflation') }}</td><td class="p-3 text-center" id="inf-a"></td><td class="p-3 text-center" id="inf-b"></td></tr>
                        <tr><td class="p-3 fw-bold text-muted">{{ __('comparison.currency') }}</td><td class="p-3 text-center" id="curr-a"></td><td class="p-3 text-center" id="curr-b"></td></tr>
                        <tr><td class="p-3 fw-bold text-muted">{{ __('comparison.exchange_rate') }}</td><td class="p-3 text-center" id="rate-a"></td><td class="p-3 text-center" id="rate-b"></td></tr>
                        <tr><td class="p-3 fw-bold text-muted">{{ __('comparison.weather') }}</td><td class="p-3 text-center" id="wea-a"></td><td class="p-3 text-center" id="wea-b"></td></tr>
                        <tr><td class="p-3 fw-bold text-muted">{{ __('comparison.temperature') }}</td><td class="p-3 text-center" id="temp-a"></td><td class="p-3 text-center" id="temp-b"></td></tr>
                        <tr><td class="p-3 fw-bold text-muted">{{ __('comparison.news_sentiment') }}</td><td class="p-3 text-center" id="news-a"></td><td class="p-3 text-center" id="news-b"></td></tr>
                        <tr><td class="p-3 fw-bold text-muted">{{ __('comparison.overall_risk_col') }}</td><td class="p-3 text-center fw-bold" id="risk-a"></td><td class="p-3 text-center fw-bold" id="risk-b"></td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recommendation Card --}}
        <div class="card shadow-sm border-0" style="border-radius: 16px; background-color: #f8f9fa; border-left: 5px solid var(--bs-primary) !important;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-lightbulb-fill text-warning me-2"></i>{{ __('comparison.recommendation') }}</h5>
                <div class="row">
                    <div class="col-md-4 border-end">
                        <div class="text-muted small mb-1">{{ __('comparison.recommended_country') }}</div>
                        <div class="fs-4 fw-bold text-primary" id="rec-country"></div>
                    </div>
                    <div class="col-md-8 ps-4">
                        <div class="text-muted small mb-1">{{ __('comparison.reason') }}</div>
                        <ul class="list-unstyled mb-0" id="rec-reasons">
                            <!-- populated by JS -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('compare-form');
    const btn = document.getElementById('compare-btn');
    const spinner = btn.querySelector('.spinner-icon');
    const resultSection = document.getElementById('result-section');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const a = document.getElementById('country_a').value;
        const b = document.getElementById('country_b').value;

        if (a === b) {
            alert('{{ __('messages.same_country') }}');
            return;
        }

        btn.disabled = true;
        spinner.classList.remove('d-none');
        spinner.classList.add('spinner-border', 'spinner-border-sm');

        fetch(`/country-comparison/data?country_a=${a}&country_b=${b}`)
            .then(res => {
                if (!res.ok) throw new Error('Network error');
                return res.json();
            })
            .then(data => {
                populateUI(data);
                resultSection.style.display = 'block';
                resultSection.scrollIntoView({ behavior: 'smooth' });
            })
            .catch(err => {
                console.error(err);
                alert('{{ __('messages.fetch_failed') }}');
            })
            .finally(() => {
                btn.disabled = false;
                spinner.classList.add('d-none');
                spinner.classList.remove('spinner-border', 'spinner-border-sm');
            });
    });

    function populateUI(data) {
        const setBadge = (elId, level) => {
            const el = document.getElementById(elId);
            el.textContent = level + ' RISK';
            el.className = 'badge px-3 py-2 fs-6 text-white bg-' + (level === 'HIGH' ? 'danger' : level === 'MEDIUM' ? 'warning text-dark' : 'success');
        };

        const setProgressBar = (elId, score, level) => {
            const el = document.getElementById(elId);
            el.style.width = score + '%';
            el.className = 'progress-bar progress-bar-striped progress-bar-animated bg-' + (level === 'HIGH' ? 'danger' : level === 'MEDIUM' ? 'warning' : 'success');
        };

        document.getElementById('flag-a').innerHTML = `<img src="${data.country_a.flag}" width="60" alt="Flag" style="border:1px solid #ddd; border-radius:4px;">`;
        document.getElementById('name-a').textContent = data.country_a.name;
        document.getElementById('score-a').textContent = data.country_a.risk_score;
        setBadge('level-a', data.country_a.risk_level);

        document.getElementById('flag-b').innerHTML = `<img src="${data.country_b.flag}" width="60" alt="Flag" style="border:1px solid #ddd; border-radius:4px;">`;
        document.getElementById('name-b').textContent = data.country_b.name;
        document.getElementById('score-b').textContent = data.country_b.risk_score;
        setBadge('level-b', data.country_b.risk_level);

        document.getElementById('bar-name-a').textContent = data.country_a.name;
        document.getElementById('bar-val-a').textContent = data.country_a.risk_score + '%';
        setProgressBar('progress-a', data.country_a.risk_score, data.country_a.risk_level);

        document.getElementById('bar-name-b').textContent = data.country_b.name;
        document.getElementById('bar-val-b').textContent = data.country_b.risk_score + '%';
        setProgressBar('progress-b', data.country_b.risk_score, data.country_b.risk_level);

        document.getElementById('th-a').textContent = data.country_a.name;
        document.getElementById('th-b').textContent = data.country_b.name;

        document.getElementById('gdp-a').textContent = data.country_a.gdp;
        document.getElementById('gdp-b').textContent = data.country_b.gdp;
        document.getElementById('inf-a').textContent = data.country_a.inflation_formatted;
        document.getElementById('inf-b').textContent = data.country_b.inflation_formatted;
        document.getElementById('curr-a').textContent = data.country_a.currency;
        document.getElementById('curr-b').textContent = data.country_b.currency;
        document.getElementById('rate-a').textContent = data.country_a.exchange_rate;
        document.getElementById('rate-b').textContent = data.country_b.exchange_rate;
        document.getElementById('wea-a').textContent = data.country_a.weather;
        document.getElementById('wea-b').textContent = data.country_b.weather;
        document.getElementById('temp-a').textContent = data.country_a.temperature;
        document.getElementById('temp-b').textContent = data.country_b.temperature;

        const styleSentiment = (s) => `<span class="badge bg-${s==='Positive'?'success':(s==='Negative'?'danger':'secondary')}">${s}</span>`;
        document.getElementById('news-a').innerHTML = styleSentiment(data.country_a.news_sentiment);
        document.getElementById('news-b').innerHTML = styleSentiment(data.country_b.news_sentiment);

        document.getElementById('risk-a').textContent = data.country_a.risk_score + ' (' + data.country_a.risk_level + ')';
        document.getElementById('risk-b').textContent = data.country_b.risk_score + ' (' + data.country_b.risk_level + ')';

        document.getElementById('rec-country').innerHTML = `<img src="${data.recommendation.flag}" width="32" class="me-2" style="border:1px solid #ccc; border-radius:4px;"> ${data.recommendation.country}`;

        const reasonsList = document.getElementById('rec-reasons');
        reasonsList.innerHTML = '';
        data.recommendation.reasons.forEach(r => {
            const li = document.createElement('li');
            li.className = 'mb-2 text-success fw-bold';
            li.innerHTML = r;
            reasonsList.appendChild(li);
        });

        const aId = document.getElementById('country_a').value;
        const bId = document.getElementById('country_b').value;
        document.getElementById('fav-btn-a').setAttribute('data-id', aId);
        document.getElementById('fav-btn-b').setAttribute('data-id', bId);

        fetch(`/favorite-monitoring/status?ids=${aId},${bId}`)
            .then(res => res.json())
            .then(favData => {
                const favs = favData.favorites;
                toggleStarUI('fav-icon-a', favs.includes(parseInt(aId)));
                toggleStarUI('fav-icon-b', favs.includes(parseInt(bId)));
            });
    }

    function toggleStarUI(iconId, isFav) {
        const icon = document.getElementById(iconId);
        if (isFav) {
            icon.classList.remove('bi-star');
            icon.classList.add('bi-star-fill');
        } else {
            icon.classList.remove('bi-star-fill');
            icon.classList.add('bi-star');
        }
    }

    document.querySelectorAll('.fav-toggle-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (!id) return;
            const iconId = this.querySelector('i').id;
            const isFav = this.querySelector('i').classList.contains('bi-star-fill');
            const method = isFav ? 'DELETE' : 'POST';
            const url = isFav ? `/favorite-monitoring/${id}` : '/favorite-monitoring';
            const body = isFav ? null : JSON.stringify({ country_id: id });

            this.disabled = true;
            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: body
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    toggleStarUI(iconId, !isFav);
                }
            })
            .finally(() => {
                this.disabled = false;
            });
        });
    });
});
</script>
@endsection
