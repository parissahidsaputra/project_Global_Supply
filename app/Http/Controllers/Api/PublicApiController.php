<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Port;
use App\Models\NewsArticle;
use App\Models\ExchangeRate;
use App\Services\DashboardService;

class PublicApiController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

    public function countries()
    {
        try {
            $countries = Country::all()->map(function ($c) {
                $iso2 = strtolower($c->iso2_code ?? '');
                $flagUrl = $iso2 ? "https://flagcdn.com/w80/{$iso2}.png" : $c->flag_url;
                
                return [
                    'id' => $c->id,
                    'name' => $c->country_name,
                    'iso_code' => $c->iso2_code,
                    'capital' => $c->capital_city,
                    'region' => $c->region,
                    'currency' => $c->currency_code,
                    'population' => null, // Assuming population is not directly in Country table based on earlier logic
                    'latitude' => $c->latitude,
                    'longitude' => $c->longitude,
                    'flag' => $flagUrl
                ];
            });

            return response()->json($countries, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch countries', 'message' => $e->getMessage()], 500);
        }
    }

    public function risk()
    {
        try {
            $countries = Country::all();
            $riskData = [];

            foreach ($countries as $country) {
                // Using existing dashboard service to get exactly what Dashboard uses
                $data = $this->dashboardService->getCountryData($country->id);
                
                $newsSentimentStr = 'Neutral';
                if ($data['risk_score']['news_score'] < 10) $newsSentimentStr = 'Positive';
                elseif ($data['risk_score']['news_score'] > 15) $newsSentimentStr = 'Negative';

                $riskData[] = [
                    'country' => $data['kpi']['country_name'],
                    'risk_score' => $data['risk_score']['total_score'],
                    'risk_level' => $data['risk_score']['risk_level'],
                    'weather' => $data['risk_score']['weather_score'],
                    'inflation' => $data['kpi']['inflation'] ? (float) $data['kpi']['inflation'] : null,
                    'exchange_rate' => $data['kpi']['latest_rate'] ? (float) $data['kpi']['latest_rate'] : null,
                    'sentiment' => $newsSentimentStr
                ];
            }

            return response()->json($riskData, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch risk data', 'message' => $e->getMessage()], 500);
        }
    }

    public function ports()
    {
        try {
            $ports = Port::with('country')->get()->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->port_name,
                    'country' => $p->country ? $p->country->country_name : null,
                    'latitude' => $p->latitude,
                    'longitude' => $p->longitude
                ];
            });

            return response()->json($ports, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch ports', 'message' => $e->getMessage()], 500);
        }
    }

    public function news()
    {
        try {
            $news = NewsArticle::with('country')->latest()->get()->map(function ($n) {
                // Determine simple sentiment based on some logic if it doesn't exist, else use neutral
                // Or just format what's available
                return [
                    'title' => $n->title,
                    'country' => $n->country ? $n->country->country_name : null,
                    'category' => $n->source ?? 'General',
                    'sentiment' => 'Neutral', // Standard default as sentiment logic is calculated in Risk Score usually
                    'published_at' => $n->published_at ? $n->published_at->toDateTimeString() : null
                ];
            });

            return response()->json($news, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch news', 'message' => $e->getMessage()], 500);
        }
    }

    public function currency()
    {
        try {
            // Find latest rates for each currency
            $rates = ExchangeRate::all()->groupBy('currency_code')->map(function ($group) {
                return $group->sortByDesc('date')->first()->exchange_rate;
            });

            return response()->json([
                'base' => 'USD',
                'rates' => $rates
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch currency rates', 'message' => $e->getMessage()], 500);
        }
    }
}
