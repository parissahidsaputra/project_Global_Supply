<?php

namespace App\Repositories;

interface DashboardRepositoryInterface
{
    // ── Legacy (backward compatibility) ──────────────────────────
    public function getCounts(): array;
    public function getLastSyncs(): array;
    public function getRecentData(): array;
    public function getExecutiveSummary($status = 'All'): array;
    public function getExecutiveCounts($status = 'All'): array;
    public function getRiskChartData($status = 'All'): array;
    public function getMapShipments($status = 'All');
    public function getLatestShipments($status = 'All');
    public function getWeatherSummary($status = 'All');
    public function getCurrencySummary();
    public function getLatestNews($status = 'All');
    public function getLastSyncTimestamp(): string;

    // ── Country Intelligence ──────────────────────────────────────

    /** All countries ordered by name for selector dropdown. */
    public function getAllCountries();

    /** First country alphabetically as default. */
    public function getDefaultCountry();

    /** Single country by ID. */
    public function getCountryById(int $id);

    /** Latest weather record for a country. */
    public function getLatestWeatherForCountry(int $countryId);

    /** Latest exchange rates for a country. */
    public function getExchangeRatesForCountry(int $countryId, int $limit = 10);

    /** Latest news articles for a country. */
    public function getNewsForCountry(int $countryId, int $limit = 10);

    /** Ports for a country with coordinates. */
    public function getPortsForCountry(int $countryId);

    /** All ports with coordinates and country name (for port map). */
    public function getAllPortsForMap();

    /**
     * Compute Country Risk Intelligence Score.
     * Formula: Weather + Inflation + Exchange Rate + News Sentiment
     * inflationRate passed from WorldBankService (null = unavailable → score 0).
     * Returns: weather_score, inflation_score, exchange_score, news_score,
     *          total_score, risk_level, weather_icon
     */
    public function computeCountryRiskScore(
        int $countryId, 
        ?float $inflationRate = null,
        $prefetchedWeather = null,
        $prefetchedExchange = null,
        ?int $prefetchedNewsCount = null
    ): array;

    /**
     * Map data — all countries with lat/lng and risk scores.
     * Includes: weather_condition, weather_icon, latest news count, port count.
     */
    public function getAllCountriesForMap(): array;

    /** Global KPI summary counts. */
    public function getGlobalSummary(): array;

    /** Exchange rate trend (labels + values) for Chart.js. */
    public function getExchangeRateTrend(int $countryId, int $limit = 12): array;

    /** Port count grouped by country (top N) for chart. */
    public function getPortCountByCountry(int $limit = 10): array;

    /** Weather trend (temperature + humidity over time) for chart. */
    public function getWeatherTrendForCountry(int $countryId, int $limit = 12): array;

    /** Risk distribution counts (LOW / MEDIUM / HIGH) across all countries. */
    public function getRiskDistributionCounts(): array;

    /** Average risk score across all countries with data. */
    public function getAverageRiskScore(): float;

    /** Count of HIGH risk countries. */
    public function getHighRiskCountryCount(): int;

    /** Risk trend labels + scores for last N countries sampled. */
    public function getRiskTrendData(int $limit = 10): array;

    /**
     * Latest published analysis articles for the user dashboard.
     * Returns max $limit articles with status = Published, newest first.
     */
    public function getLatestAnalysisArticles(int $limit = 5);
}
