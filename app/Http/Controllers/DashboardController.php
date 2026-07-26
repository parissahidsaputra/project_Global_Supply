<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

    /**
     * Render the Country Intelligence Dashboard (initial page load).
     */
    public function index(Request $request)
    {
        $countryId = $request->query('country_id')
            ? (int) $request->query('country_id')
            : null;

        $data = $this->dashboardService->getIntelligenceDashboard($countryId);
        return view('dashboard.index', $data);
    }

    /**
     * AJAX — full country refresh called by the country selector.
     * Returns every widget payload needed to update the page without reload.
     */
    public function countryData(Request $request)
    {
        $request->validate([
            'country_id' => 'required|integer|exists:countries,id',
        ]);

        $data = $this->dashboardService->getCountryData(
            (int) $request->input('country_id')
        );

        return response()->json([
            // KPI + economic indicators (DB + World Bank merged)
            'kpi'             => $data['kpi'],

            // Risk score (4-component formula)
            'risk_score'      => $data['risk_score'],

            // Weather (weather_data table)
            'weather'         => $data['weather']
                ? [
                    'weather_condition'   => $data['weather']->weather_condition,
                    'weather_description' => $data['weather']->weather_description,
                    'temperature'         => $data['weather']->temperature,
                    'humidity'            => $data['weather']->humidity,
                    'wind_speed'          => $data['weather']->wind_speed,
                    'observation_time'    => $data['weather']->observation_time?->format('d M Y H:i'),
                ]
                : null,

            // Exchange rates (exchange_rates table)
            'exchange_rates'  => $data['exchange_rates']->map(fn($r) => [
                'base_currency'   => $r->base_currency,
                'target_currency' => $r->target_currency,
                'exchange_rate'   => $r->exchange_rate,
                'exchange_date'   => $r->exchange_date?->format('d M Y'),
            ]),

            // News (news_articles & analysis_articles)
            'news'            => $data['news']->map(fn($n) => [
                'title'        => $n->title,
                'description'  => $n->description,
                'source'       => $n->source,
                'url'          => $n->url,
                'article_url'  => $n->article_url ?: $n->url,
                'published_at' => $n->published_at ? \Carbon\Carbon::parse($n->published_at)->format('d M Y') : '',
                'is_analysis'  => $n->is_analysis ?? false,
                'category'     => $n->category ?? null,
            ]),

            // Ports (ports table — port coords only, never country coords)
            'ports'           => $data['ports']->map(fn($p) => [
                'port_name' => $p->port_name,
                'port_code' => $p->port_code,
                'city'      => $p->city,
                'latitude'  => (float) $p->latitude,
                'longitude' => (float) $p->longitude,
                'status'    => $p->status,
            ]),

            // Chart data
            'exchange_trend'  => $data['exchange_trend'],
            'weather_trend'   => $data['weather_trend'],
            'gdp_trend'       => $data['gdp_trend'],
            'inflation_trend' => $data['inflation_trend'],
        ]);
    }

    /**
     * AJAX — fetch ONLY the risk score for a specific country.
     */
    public function countryRisk(int $countryId)
    {
        $score = $this->dashboardService->getCountryRiskScoreOnly($countryId);
        
        if (isset($score['error'])) {
            return response()->json(['error' => $score['error']], 404);
        }

        return response()->json($score);
    }
}
