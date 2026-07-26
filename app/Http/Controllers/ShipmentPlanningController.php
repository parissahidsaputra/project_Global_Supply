<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use App\Models\Country;
use App\Models\Port;
use App\Models\WeatherData;
use App\Models\ExchangeRate;
use App\Models\NewsArticle;
use App\Models\Shipment;
use App\Services\ShipmentService;

class ShipmentPlanningController extends Controller
{
    public function __construct(protected ShipmentService $shipmentService) {}

    /**
     * Return ports for a given country (AJAX for cascading dropdowns).
     */
    public function portsByCountry(int $countryId): JsonResponse
    {
        $ports = Port::where('country_id', $countryId)
            ->orderBy('port_name')
            ->get(['id', 'port_name', 'port_code', 'city', 'latitude', 'longitude', 'status']);

        return response()->json($ports);
    }

    /**
     * Validate form, create a Planning shipment record, redirect to index.
     * Transit days estimated via Haversine distance / average 600 km per sea day.
     */
    public function plan(Request $request)
    {
        $data = $request->validate([
            'origin_country_id'      => 'required|integer|exists:countries,id',
            'origin_port_id'         => 'required|integer|exists:ports,id',
            'destination_country_id' => 'required|integer|exists:countries,id',
            'destination_port_id'    => 'required|integer|exists:ports,id',
            'cargo_type'             => 'required|string|max:100',
            'cargo_weight'           => 'nullable|numeric|min:0',
            'departure_date'         => 'nullable|date',
            'priority'               => 'nullable|string|in:Normal,High,Urgent',
            'notes'                  => 'nullable|string|max:1000',
        ]);

        // ── Estimated arrival from Haversine distance ────────────────
        $originPort = Port::findOrFail($data['origin_port_id']);
        $destPort   = Port::findOrFail($data['destination_port_id']);

        $departure = isset($data['departure_date'])
            ? Carbon::parse($data['departure_date'])
            : Carbon::now()->addDays(3);

        $estimatedArrival = null;
        if ($originPort->latitude && $originPort->longitude &&
            $destPort->latitude   && $destPort->longitude) {
            $distKm          = $this->haversine(
                (float) $originPort->latitude,  (float) $originPort->longitude,
                (float) $destPort->latitude,    (float) $destPort->longitude
            );
            $transitDays     = max(1, (int) round($distKm / 600));
            $estimatedArrival = $departure->copy()->addDays($transitDays);
        }

        // ── Build shipment payload ───────────────────────────────────
        $payload = [
            'origin_country_id'      => $data['origin_country_id'],
            'origin_port_id'         => $data['origin_port_id'],
            'destination_country_id' => $data['destination_country_id'],
            'destination_port_id'    => $data['destination_port_id'],
            'cargo_type'             => $data['cargo_type'],
            'cargo_description'      => trim(
                ($data['notes'] ?? '') . ($data['cargo_weight'] ? ' | ' . $data['cargo_weight'] . ' kg' : '')
            ) ?: null,
            'departure_date'         => $departure->format('Y-m-d'),
            'estimated_arrival'      => $estimatedArrival?->format('Y-m-d'),
            'shipment_status'        => 'Planning',
        ];

        $shipment = $this->shipmentService->createShipment($payload);

        return redirect()
            ->route('shipments.index')
            ->with('planning_success', $shipment->shipment_code);
    }

    // ── Helpers ───────────────────────────────────────────────────────

    /**
     * Haversine formula — great-circle distance between two coordinates (km).
     */
    public function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a    = sin($dLat / 2) ** 2
              + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    // ── Risk Engine (used by the Shipment Detail page) ────────────────

    /**
     * Calculate a 0–100 risk score for an existing shipment using live data.
     * Returns score, level, factors array, and recommended action string.
     */
    public static function calculateRisk(Shipment $shipment): array
    {
        $score   = 0;
        $factors = [];

        // Load related data
        $originWeather = WeatherData::where('country_id', $shipment->origin_country_id)
            ->latest('updated_at')->first();
        $destWeather   = WeatherData::where('country_id', $shipment->destination_country_id)
            ->latest('updated_at')->first();
        $originRate    = ExchangeRate::where('country_id', $shipment->origin_country_id)
            ->latest('updated_at')->first();
        $destRate      = ExchangeRate::where('country_id', $shipment->destination_country_id)
            ->latest('updated_at')->first();
        $news          = NewsArticle::whereIn('country_id', [
                $shipment->origin_country_id,
                $shipment->destination_country_id,
            ])->orderByDesc('published_at')->limit(6)->get();

        // Weather risk
        $severeConditions = ['storm','thunderstorm','hurricane','typhoon','cyclone','blizzard','tornado'];
        $mediumConditions = ['heavy rain','fog','hail','snow','freezing rain'];

        $oWc = strtolower($originWeather?->weather_condition ?? '');
        $dWc = strtolower($destWeather?->weather_condition ?? '');

        if (in_array($oWc, $severeConditions))      { $score += 25; $factors[] = ['key' => 'weather', 'label' => 'Severe weather at origin',      'level' => 'high']; }
        elseif (in_array($oWc, $mediumConditions))  { $score += 12; $factors[] = ['key' => 'weather', 'label' => 'Adverse weather at origin',     'level' => 'medium']; }

        if (in_array($dWc, $severeConditions))      { $score += 25; $factors[] = ['key' => 'weather', 'label' => 'Severe weather at destination', 'level' => 'high']; }
        elseif (in_array($dWc, $mediumConditions))  { $score += 12; $factors[] = ['key' => 'weather', 'label' => 'Adverse weather at destination','level' => 'medium']; }

        // Currency risk
        $oRate = (float) ($originRate?->exchange_rate ?? 0);
        $dRate = (float) ($destRate?->exchange_rate ?? 0);
        if ($oRate > 1000)      { $score += 15; $factors[] = ['key' => 'currency', 'label' => 'High currency volatility (origin)',      'level' => 'high']; }
        elseif ($oRate > 100)   { $score += 8;  $factors[] = ['key' => 'currency', 'label' => 'Moderate exchange rate (origin)',         'level' => 'medium']; }
        if ($dRate > 1000)      { $score += 15; $factors[] = ['key' => 'currency', 'label' => 'High currency volatility (destination)', 'level' => 'high']; }
        elseif ($dRate > 100)   { $score += 8;  $factors[] = ['key' => 'currency', 'label' => 'Moderate exchange rate (destination)',   'level' => 'medium']; }

        // Port risk
        if ($shipment->originPort && $shipment->originPort->status !== 'Active') {
            $score += 20; $factors[] = ['key' => 'port', 'label' => 'Origin port inactive',      'level' => 'high'];
        }
        if ($shipment->destinationPort && $shipment->destinationPort->status !== 'Active') {
            $score += 20; $factors[] = ['key' => 'port', 'label' => 'Destination port inactive', 'level' => 'high'];
        }

        // News risk
        $negCount = $news->filter(fn($n) =>
            $n->sentiment === 'negative' ||
            preg_match('/\b(crisis|conflict|strike|sanction|disruption|war|ban|embargo|collapse)\b/i',
                ($n->title ?? '') . ' ' . ($n->description ?? ''))
        )->count();
        if ($negCount >= 2)      { $score += 15; $factors[] = ['key' => 'news', 'label' => 'Multiple negative news signals',  'level' => 'high']; }
        elseif ($negCount === 1) { $score += 7;  $factors[] = ['key' => 'news', 'label' => 'Negative news detected',          'level' => 'medium']; }

        // Shipment delay risk
        if ($shipment->shipment_status === 'Delayed') {
            $score += 10; $factors[] = ['key' => 'logistics', 'label' => 'Shipment is currently delayed', 'level' => 'high'];
        }

        $score = min(100, $score);
        $level = $score >= 60 ? 'HIGH' : ($score >= 30 ? 'MEDIUM' : 'LOW');

        // Recommended action
        $action = match(true) {
            $score >= 60 && $negCount >= 2           => 'Hold shipment — high risk across multiple factors.',
            $score >= 60                             => 'Delay departure and reassess conditions.',
            in_array($oWc, $severeConditions)
                || in_array($dWc, $severeConditions) => 'Monitor weather closely before departure.',
            $oRate > 1000 || $dRate > 1000           => 'Lock procurement costs — high currency volatility.',
            $negCount >= 1                           => 'Review latest news before departing.',
            $score >= 30                             => 'Proceed with caution. Monitor during transit.',
            default                                  => 'Proceed — conditions are favourable.',
        };

        // Weather scores for breakdown bars (0–25 each)
        $weatherScore  = min(25, ($score >= 60 ? 20 : ($score >= 30 ? 12 : 5)));
        $currencyScore = min(25, ($oRate + $dRate) > 2000 ? 20 : (($oRate + $dRate) > 200 ? 10 : 3));
        $newsScore     = min(25, $negCount * 8);
        $portScore     = min(25,
            (($shipment->originPort?->status !== 'Active' ? 12 : 0) +
             ($shipment->destinationPort?->status !== 'Active' ? 12 : 0))
        );

        return compact(
            'score', 'level', 'factors', 'action',
            'weatherScore', 'currencyScore', 'newsScore', 'portScore',
            'originWeather', 'destWeather', 'originRate', 'destRate', 'news'
        );
    }
}
