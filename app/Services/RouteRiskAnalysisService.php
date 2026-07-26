<?php

namespace App\Services;

use App\Models\RouteRiskAnalysis;
use App\Repositories\RouteRiskAnalysisRepositoryInterface;
use App\Repositories\ShipmentRepositoryInterface;
use App\Models\WeatherData;
use Illuminate\Support\Facades\Log;

class RouteRiskAnalysisService
{
    protected RouteRiskAnalysisRepositoryInterface $riskRepository;
    protected ShipmentRepositoryInterface          $shipmentRepository;

    public function __construct(
        RouteRiskAnalysisRepositoryInterface $riskRepository,
        ShipmentRepositoryInterface          $shipmentRepository
    ) {
        $this->riskRepository     = $riskRepository;
        $this->shipmentRepository = $shipmentRepository;
    }

    // ── Read ──────────────────────────────────────────────────────

    public function getPaginated(array $filters, int $perPage = 10)
    {
        return $this->riskRepository->getPaginated($filters, $perPage);
    }

    public function findById(int $id)
    {
        return $this->riskRepository->findById($id);
    }

    public function findByShipmentId(int $shipmentId)
    {
        return $this->riskRepository->findByShipmentId($shipmentId);
    }

    public function getRiskLevelOptions(): array
    {
        return ['LOW', 'MEDIUM', 'HIGH'];
    }

    // ── Calculate & Persist ───────────────────────────────────────

    /**
     * Run the risk analysis for a given shipment and save (upsert) the result.
     *
     * Formula:
     *   route_score = (origin_country_risk × 0.40)
     *               + (destination_country_risk × 0.40)
     *               + (weather_risk × 0.20)
     *
     * Risk Level:
     *   0–30   → LOW
     *   31–70  → MEDIUM
     *   71–100 → HIGH
     *
     * @return RouteRiskAnalysis
     */
    public function analyseShipment(int $shipmentId): RouteRiskAnalysis
    {
        $shipment = $this->shipmentRepository->findById($shipmentId);

        // ── 1. Derive Origin Country Risk ─────────────────────────
        $originRisk = $this->calculateCountryRisk($shipment->origin_country_id);

        // ── 2. Derive Destination Country Risk ────────────────────
        $destinationRisk = $this->calculateCountryRisk($shipment->destination_country_id);

        // ── 3. Derive Weather Risk ────────────────────────────────
        // Use the average of origin and destination weather risk
        $weatherRisk = round(
            ($this->calculateWeatherRisk($shipment->origin_country_id)
             + $this->calculateWeatherRisk($shipment->destination_country_id)) / 2,
            2
        );

        // ── 4. Composite Route Score ──────────────────────────────
        $routeScore = round(
            ($originRisk * 0.40) + ($destinationRisk * 0.40) + ($weatherRisk * 0.20),
            2
        );

        $riskLevel = RouteRiskAnalysis::scoreToLevel($routeScore);

        // ── 5. Build human-readable notes ─────────────────────────
        $notes = implode('; ', array_filter([
            "Origin ({$shipment->originCountry->country_name}) risk: {$originRisk}",
            "Destination ({$shipment->destinationCountry->country_name}) risk: {$destinationRisk}",
            "Avg weather risk: {$weatherRisk}",
            "Composite score: {$routeScore} → {$riskLevel}",
        ]));

        Log::info("[RouteRiskAnalysis] Shipment #{$shipmentId} ({$shipment->shipment_code}): "
            . "score={$routeScore}, level={$riskLevel}");

        // ── 6. Upsert ─────────────────────────────────────────────
        return $this->riskRepository->updateOrCreateByShipment($shipmentId, [
            'origin_country_risk'      => $originRisk,
            'destination_country_risk' => $destinationRisk,
            'weather_risk'             => $weatherRisk,
            'route_score'              => $routeScore,
            'risk_level'               => $riskLevel,
            'analysis_notes'           => $notes,
        ]);
    }

    /**
     * Run analysis for every shipment and return an aggregate result summary.
     */
    public function analyseAllShipments(): array
    {
        $shipments   = $this->shipmentRepository->getAll();
        $analysed    = 0;
        $errors      = 0;

        foreach ($shipments as $shipment) {
            try {
                $this->analyseShipment($shipment->id);
                $analysed++;
            } catch (\Exception $e) {
                Log::error("[RouteRiskAnalysis] Failed for shipment #{$shipment->id}: " . $e->getMessage());
                $errors++;
            }
        }

        return [
            'success'  => true,
            'analysed' => $analysed,
            'errors'   => $errors,
            'message'  => "Analysed {$analysed} shipment(s). Errors: {$errors}.",
        ];
    }

    // ── Private Scoring Algorithms ────────────────────────────────

    /**
     * Derive a 0–100 risk score for a country based on its latest weather data.
     *
     * Scoring heuristics (extensible — plug in real geopolitical data in Sprint 6):
     *  - Extreme temperature  → raises risk
     *  - High wind speed      → raises risk
     *  - Severe weather code  → raises risk
     *
     * Returns a value between 0 and 100.
     */
    private function calculateCountryRisk(int $countryId): float
    {
        $risk = app(\App\Repositories\DashboardRepositoryInterface::class)->computeCountryRiskScore($countryId);
        return (float) $risk['total_score'];
    }

    /**
     * Derive a weather-specific 0–100 risk score focused on wind and conditions
     * (these are the factors most relevant to maritime / air freight disruptions).
     */
    private function calculateWeatherRisk(int $countryId): float
    {
        $risk = app(\App\Repositories\DashboardRepositoryInterface::class)->computeCountryRiskScore($countryId);
        // The weather_score is 0-25. We scale it to 0-100 since the route formula uses weights on a 0-100 scale.
        return (float) ($risk['weather_score'] * 4);
    }
}
