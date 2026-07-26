<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;
use App\Repositories\DashboardRepositoryInterface;

class CountryComparisonController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService,
        protected DashboardRepositoryInterface $dashboardRepository
    ) {}

    public function index()
    {
        $countries = $this->dashboardRepository->getAllCountries();
        return view('country_comparison.index', compact('countries'));
    }

    public function data(Request $request)
    {
        $request->validate([
            'country_a' => 'required|integer|exists:countries,id',
            'country_b' => 'required|integer|exists:countries,id',
        ]);

        $dataA = $this->dashboardService->getCountryData((int) $request->input('country_a'));
        $dataB = $this->dashboardService->getCountryData((int) $request->input('country_b'));

        $formatData = function($data) {
            // In the risk scoring logic, lower news score = better sentiment
            $newsSentimentStr = 'Neutral';
            if ($data['risk_score']['news_score'] < 10) $newsSentimentStr = 'Positive';
            elseif ($data['risk_score']['news_score'] > 15) $newsSentimentStr = 'Negative';

            $iso2 = strtolower($data['kpi']['iso2_code'] ?? '');
            $flagUrl = $iso2 ? "https://flagcdn.com/w80/{$iso2}.png" : ($data['kpi']['flag_url'] ?? '');

            return [
                'name' => $data['kpi']['country_name'],
                'flag' => $flagUrl,
                'risk_level' => $data['risk_score']['risk_level'],
                'risk_score' => $data['risk_score']['total_score'],
                'gdp' => $data['kpi']['gdp_formatted'],
                'inflation' => $data['kpi']['inflation'],
                'inflation_formatted' => $data['kpi']['inflation_formatted'],
                'currency' => $data['kpi']['currency_code'],
                'exchange_rate' => $data['kpi']['latest_rate'] ?? '-',
                'weather' => $data['kpi']['weather_condition'],
                'weather_score' => $data['risk_score']['weather_score'],
                'temperature' => isset($data['kpi']['temperature']) ? $data['kpi']['temperature'] . '°C' : '-',
                'news_sentiment' => $newsSentimentStr,
                'news_score' => $data['risk_score']['news_score'],
            ];
        };

        $a = $formatData($dataA);
        $b = $formatData($dataB);

        // Recommendation Logic
        $reasons = [];
        $recommended = null;

        // Overall risk is the primary deciding factor
        if ($a['risk_score'] <= $b['risk_score']) {
            $recommended = $a;
            if ($a['risk_score'] < $b['risk_score']) {
                $reasons[] = '✔ Lower Overall Risk';
            } else {
                $reasons[] = '✔ Equal Overall Risk';
            }
        } else {
            $recommended = $b;
            $reasons[] = '✔ Lower Overall Risk';
        }

        $other = ($recommended['name'] === $a['name']) ? $b : $a;

        if ($recommended['inflation'] !== null && $other['inflation'] !== null) {
            if ((float)$recommended['inflation'] < (float)$other['inflation']) {
                $reasons[] = '✔ Lower Inflation';
            }
        }
        
        if ($recommended['weather_score'] < $other['weather_score']) {
            $reasons[] = '✔ Better Weather Conditions';
        }
        
        if ($recommended['news_score'] < $other['news_score']) {
            $reasons[] = '✔ Positive News Sentiment';
        }
        
        if ($recommended['exchange_rate'] !== '-' && $other['exchange_rate'] !== '-') {
            $reasons[] = '✔ Stable Exchange Rate';
        }
        
        // Fallback reason if it's too similar
        if (count($reasons) === 0 || (count($reasons) === 1 && str_contains($reasons[0], 'Equal'))) {
             $reasons[] = '✔ Marginally Better Overall Indicators';
        }

        return response()->json([
            'country_a' => $a,
            'country_b' => $b,
            'recommendation' => [
                'country' => $recommended['name'],
                'flag' => $recommended['flag'],
                'reasons' => array_unique($reasons)
            ]
        ]);
    }
}
