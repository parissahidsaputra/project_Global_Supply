<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FavoriteCountry;
use App\Models\Country;
use App\Services\DashboardService;

class FavoriteMonitoringController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

    // ── Index ─────────────────────────────────────────────────────────

    public function index()
    {
        $favorites = FavoriteCountry::with('country')->get();

        $monitoredData = [];
        foreach ($favorites as $fav) {
            $data = $this->dashboardService->getCountryData($fav->country_id);

            $newsSentimentStr = 'Neutral';
            if ($data['risk_score']['news_score'] < 10)  $newsSentimentStr = 'Positive';
            elseif ($data['risk_score']['news_score'] > 15) $newsSentimentStr = 'Negative';

            $iso2    = strtolower($data['kpi']['iso2_code'] ?? '');
            $flagUrl = $iso2 ? "https://flagcdn.com/w80/{$iso2}.png" : ($data['kpi']['flag_url'] ?? '');

            $monitoredData[] = [
                'id'            => $fav->country_id,
                'name'          => $data['kpi']['country_name'],
                'flag'          => $flagUrl,
                'risk_level'    => $data['risk_score']['risk_level'],
                'risk_score'    => $data['risk_score']['total_score'],
                'gdp'           => $data['kpi']['gdp_formatted'],
                'inflation'     => $data['kpi']['inflation_formatted'],
                'exchange_rate' => $data['kpi']['latest_rate']
                    ? number_format($data['kpi']['latest_rate'], 4) . ' ' . $data['kpi']['rate_currency']
                    : 'N/A',
                'weather'       => $data['kpi']['weather_condition'],
                'temperature'   => isset($data['kpi']['temperature']) ? $data['kpi']['temperature'] . '°C' : 'N/A',
                'news_sentiment'=> $newsSentimentStr,
                'last_updated'  => $fav->updated_at->diffForHumans(),
            ];
        }

        return view('favorite_monitoring.index', compact('monitoredData'));
    }

    // ── AJAX: check which of the given country ids are already favoured ──

    public function status(Request $request)
    {
        $ids       = explode(',', $request->input('ids', ''));
        $favorites = FavoriteCountry::whereIn('country_id', $ids)->pluck('country_id')->toArray();
        return response()->json(['favorites' => $favorites]);
    }

    // ── AJAX store (used by Country Comparison page) ─────────────────

    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|integer|exists:countries,id',
        ]);

        $countryId = (int) $request->input('country_id');
        $exists    = FavoriteCountry::where('country_id', $countryId)->exists();

        if ($exists) {
            return response()->json([
                'success'  => false,
                'already'  => true,
                'message'  => __('favorites.already_exists'),
            ]);
        }

        FavoriteCountry::create(['country_id' => $countryId]);

        return response()->json([
            'success' => true,
            'message' => __('favorites.added_success'),
        ]);
    }

    // ── Web POST from Dashboard ───────────────────────────────────────
    // Called via a standard form POST (with redirect) from the Dashboard.

    public function storeFromDashboard(Request $request)
    {
        $request->validate([
            'country_id' => 'required|integer|exists:countries,id',
        ]);

        $countryId = (int) $request->input('country_id');
        $country   = Country::find($countryId);
        $name      = $country?->country_name ?? 'Country';

        $exists = FavoriteCountry::where('country_id', $countryId)->exists();

        if ($exists) {
            return redirect()
                ->route('dashboard', ['country_id' => $countryId])
                ->with('fav_warning', __('favorites.already_exists'));
        }

        FavoriteCountry::create(['country_id' => $countryId]);

        return redirect()
            ->route('dashboard', ['country_id' => $countryId])
            ->with('fav_success', __('favorites.added_success_name', ['name' => $name]));
    }

    // ── Destroy ───────────────────────────────────────────────────────

    public function destroy($countryId)
    {
        FavoriteCountry::where('country_id', $countryId)->delete();
        return response()->json(['success' => true, 'message' => 'Removed from favorites']);
    }
}
