<?php

namespace App\Services;

use App\Repositories\DashboardRepositoryInterface;

/**
 * DashboardService
 * ─────────────────────────────────────────────────────────────────
 * Orchestrates data for the Country Intelligence Dashboard.
 *
 * Architecture:
 *   Controller → DashboardService → DashboardRepository (DB)
 *                               ↘ WorldBankService     (API)
 *
 * This service is the only place that merges DB + external API data.
 * No Eloquent queries here — everything goes through the Repository.
 * No World Bank HTTP calls in Repository — those stay in WorldBankService.
 * ─────────────────────────────────────────────────────────────────
 */
class DashboardService
{
    public function __construct(
        protected DashboardRepositoryInterface $dashboardRepository,
        protected WorldBankService             $worldBankService,
    ) {}

    // ── Legacy (backward compatibility with other modules) ─────────

    public function getDashboardData($status = 'All'): array
    {
        return [
            'executive_summary' => $this->dashboardRepository->getExecutiveSummary($status),
            'executive_counts'  => $this->dashboardRepository->getExecutiveCounts($status),
            'risk_chart_data'   => $this->dashboardRepository->getRiskChartData($status),
            'map_shipments'     => $this->dashboardRepository->getMapShipments($status),
            'latest_shipments'  => $this->dashboardRepository->getLatestShipments($status),
            'weather_summary'   => $this->dashboardRepository->getWeatherSummary($status),
            'currency_summary'  => $this->dashboardRepository->getCurrencySummary(),
            'latest_news'       => $this->dashboardRepository->getLatestNews($status),
            'last_sync'         => $this->dashboardRepository->getLastSyncTimestamp(),
        ];
    }

    // ── Country Intelligence Dashboard ─────────────────────────────

    /**
     * Full initial page load payload.
     * countryId = null → uses first country alphabetically as default.
     */
    public function getIntelligenceDashboard(?int $countryId = null): array
    {
        $countries     = $this->dashboardRepository->getAllCountries();
        $globalSummary = $this->dashboardRepository->getGlobalSummary();

        $globalKpi = [
            'countries_count'     => $globalSummary['total_countries'],
            'ports_count'         => $globalSummary['total_ports'],
            'weather_signals'     => $globalSummary['total_weather'],
            'news_signals'        => $globalSummary['total_news'],
            'avg_risk_score'      => $this->dashboardRepository->getAverageRiskScore(),
            'high_risk_countries' => $this->dashboardRepository->getHighRiskCountryCount(),
        ];

        // Resolve default country
        if (!$countryId) {
            $default   = $this->dashboardRepository->getDefaultCountry();
            $countryId = $default?->id;
        }

        $emptyPayload = [
            'countries'        => $countries,
            'global_summary'   => $globalSummary,
            'global_kpi'       => $globalKpi,
            'selected_country' => null,
            'kpi'              => null,
            'risk_score'       => null,
            'weather'          => null,
            'exchange_rates'   => collect(),
            'news'             => collect(),
            'ports'            => collect(),
            'exchange_trend'   => ['labels' => [], 'values' => [], 'currency' => ''],
            'weather_trend'    => ['labels' => [], 'temperature' => [], 'humidity' => []],
            'gdp_trend'        => ['labels' => [], 'values' => []],
            'inflation_trend'  => ['labels' => [], 'values' => []],
            'port_chart'       => ['labels' => [], 'values' => []],
            'risk_distribution'=> ['LOW' => 0, 'MEDIUM' => 0, 'HIGH' => 0],
            'risk_trend'       => ['labels' => [], 'values' => []],
            'map_data'         => [],
        ];

        if (!$countryId) return $emptyPayload;

        // ── DB data (via Repository) ──────────────────────────────
        $country   = $this->dashboardRepository->getCountryById($countryId);
        $weather   = $this->dashboardRepository->getLatestWeatherForCountry($countryId);
        $rates     = $this->dashboardRepository->getExchangeRatesForCountry($countryId, 10);
        $news      = $this->dashboardRepository->getNewsForCountry($countryId, 5);
        $ports     = $this->dashboardRepository->getPortsForCountry($countryId);
        // ── World Bank economic data (via WorldBankService) ───────
        $iso2       = $country->iso2_code ?? 'US';
        $wbData     = $this->worldBankService->getCountryIndicators($iso2);
        $gdpTrend   = $this->worldBankService->getGdpTrend($iso2, 5);
        $infTrend   = $this->worldBankService->getInflationTrend($iso2, 5);

        // Pass World Bank inflation into risk engine so formula is complete
        $riskScore = $this->dashboardRepository->computeCountryRiskScore(
            $countryId,
            $wbData['inflation'] // null-safe — repository handles null gracefully
        );

        // ── KPI object: DB columns + World Bank merge ─────────────
        $kpi = [
            // From countries table (verified columns)
            'country_name'  => $country->country_name,
            'iso2_code'     => $country->iso2_code,
            'iso3_code'     => $country->iso3_code,
            'region'        => $country->region,
            'sub_region'    => $country->sub_region,
            'capital_city'  => $country->capital_city,
            'currency_code' => $country->currency_code,
            'currency_name' => $country->currency_name,
            'flag_url'      => $country->flag_url,
            // From World Bank API
            'gdp'           => $wbData['gdp'],
            'gdp_formatted' => WorldBankService::formatGdp($wbData['gdp']),
            'inflation'     => $wbData['inflation'],
            'inflation_formatted' => WorldBankService::formatInflation($wbData['inflation']),
            'population'    => $wbData['population'],
            'population_formatted' => WorldBankService::formatPopulation($wbData['population']),
            // From weather_data table
            'weather_condition' => $weather?->weather_condition ?? 'N/A',
            'weather_icon'      => $riskScore['weather_icon'],
            'temperature'       => $weather?->temperature,
            'humidity'          => $weather?->humidity,
            'wind_speed'        => $weather?->wind_speed,
            'observation_time'  => $weather?->observation_time?->format('d M Y H:i'),
            // From exchange_rates table
            'latest_rate'   => $rates->first()?->exchange_rate,
            'rate_currency' => $rates->first()?->target_currency,
            'rate_date'     => $rates->first()?->exchange_date?->format('d M Y'),
            // Derived counts
            'port_count'    => $ports->count(),
            'news_count'    => $news->count(),
        ];

        // ── DB chart data ─────────────────────────────────────────
        $exchangeTrend    = $this->dashboardRepository->getExchangeRateTrend($countryId, 12);
        $weatherTrend     = $this->dashboardRepository->getWeatherTrendForCountry($countryId, 12);
        $portChart        = $this->dashboardRepository->getPortCountByCountry(10);
        $riskDistribution = $this->dashboardRepository->getRiskDistributionCounts();
        $riskTrend        = $this->dashboardRepository->getRiskTrendData(10);
        $mapData          = $this->dashboardRepository->getAllCountriesForMap();

        return [
            'countries'        => $countries,
            'global_summary'   => $globalSummary,
            'global_kpi'       => $globalKpi,
            'selected_country' => $country,
            'kpi'              => $kpi,
            'risk_score'       => $riskScore,
            'weather'          => $weather,
            'exchange_rates'   => $rates,
            'news'             => $news,
            'ports'            => $ports,
            'exchange_trend'   => $exchangeTrend,
            'weather_trend'    => $weatherTrend,
            'gdp_trend'        => $gdpTrend,
            'inflation_trend'  => $infTrend,
            'port_chart'       => $portChart,
            'risk_distribution'=> $riskDistribution,
            'risk_trend'       => $riskTrend,
            'map_data'         => $mapData,
            'analysis_articles'=> $this->dashboardRepository->getLatestAnalysisArticles(5),
        ];
    }

    /**
     * AJAX refresh for a single country.
     * Lightweight — does NOT re-compute map data for all 250 countries.
     * The map is already rendered on initial page load.
     */
    public function getCountryData(int $countryId): array
    {
        $country   = $this->dashboardRepository->getCountryById($countryId);
        $weather   = $this->dashboardRepository->getLatestWeatherForCountry($countryId);
        $rates     = $this->dashboardRepository->getExchangeRatesForCountry($countryId, 10);
        $news      = $this->dashboardRepository->getNewsForCountry($countryId, 5);
        $ports     = $this->dashboardRepository->getPortsForCountry($countryId);

        $iso2      = $country->iso2_code ?? 'US';
        $wbData    = $this->worldBankService->getCountryIndicators($iso2);
        $gdpTrend  = $this->worldBankService->getGdpTrend($iso2, 5);
        $infTrend  = $this->worldBankService->getInflationTrend($iso2, 5);

        $riskScore = $this->dashboardRepository->computeCountryRiskScore(
            $countryId,
            $wbData['inflation']
        );

        $exchangeTrend = $this->dashboardRepository->getExchangeRateTrend($countryId, 12);
        $weatherTrend  = $this->dashboardRepository->getWeatherTrendForCountry($countryId, 12);

        return [
            'kpi'             => [
                'country_name'         => $country->country_name,
                'iso2_code'            => $country->iso2_code,
                'iso3_code'            => $country->iso3_code,
                'region'               => $country->region,
                'sub_region'           => $country->sub_region ?? null,
                'capital_city'         => $country->capital_city,
                'currency_code'        => $country->currency_code,
                'currency_name'        => $country->currency_name,
                'flag_url'             => $country->flag_url,
                'gdp'                  => $wbData['gdp'],
                'gdp_formatted'        => WorldBankService::formatGdp($wbData['gdp']),
                'inflation'            => $wbData['inflation'],
                'inflation_formatted'  => WorldBankService::formatInflation($wbData['inflation']),
                'population'           => $wbData['population'],
                'population_formatted' => WorldBankService::formatPopulation($wbData['population']),
                'weather_condition'    => $weather?->weather_condition ?? 'N/A',
                'weather_icon'         => $riskScore['weather_icon'],
                'temperature'          => $weather?->temperature,
                'humidity'             => $weather?->humidity,
                'wind_speed'           => $weather?->wind_speed,
                'observation_time'     => $weather?->observation_time?->format('d M Y H:i'),
                'latest_rate'          => $rates->first()?->exchange_rate,
                'rate_currency'        => $rates->first()?->target_currency,
                'rate_date'            => $rates->first()?->exchange_date?->format('d M Y'),
                'port_count'           => $ports->count(),
                'news_count'           => $news->count(),
            ],
            'risk_score'      => $riskScore,
            'weather'         => $weather,
            'exchange_rates'  => $rates,
            'news'            => $news,
            'ports'           => $ports,
            'exchange_trend'  => $exchangeTrend,
            'weather_trend'   => $weatherTrend,
            'gdp_trend'       => $gdpTrend,
            'inflation_trend' => $infTrend,
        ];
    }

    /**
     * Retrieve ONLY the risk score for a single country.
     * Used by lightweight AJAX calls (e.g. Add Shipment form).
     */
    public function getCountryRiskScoreOnly(int $countryId): array
    {
        $country = $this->dashboardRepository->getCountryById($countryId);
        if (!$country) {
            return ['error' => 'Country not found'];
        }
        
        $iso2   = $country->iso2_code ?? 'US';
        $wbData = $this->worldBankService->getCountryIndicators($iso2);
        
        return $this->dashboardRepository->computeCountryRiskScore(
            $countryId,
            $wbData['inflation']
        );
    }
}
