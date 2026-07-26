<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * WorldBankService
 * ─────────────────────────────────────────────────────────────────
 * Fetches GDP, Inflation, and Population trend data from the
 * World Bank Open Data API v2.
 *
 * No API key required — fully public endpoint.
 * All results are cached per country to avoid redundant requests.
 *
 * Endpoints used:
 *  GDP     : NY.GDP.MKTP.CD  (current USD)
 *  Inflation: FP.CPI.TOTL.ZG (consumer prices, annual %)
 *  Population: SP.POP.TOTL   (total population)
 *
 * Base URL: https://api.worldbank.org/v2/country/{iso2}/indicator/{code}
 *           ?format=json&mrv={years}&per_page={n}
 * ─────────────────────────────────────────────────────────────────
 */
class WorldBankService
{
    private const BASE_URL    = 'https://api.worldbank.org/v2/country';
    private const CACHE_TTL   = 60 * 60 * 6; // 6 hours — data is published annually
    private const TIMEOUT     = 8;
    private const RETRY_TIMES = 2;
    private const RETRY_SLEEP = 800;

    // World Bank indicator codes
    private const IND_GDP        = 'NY.GDP.MKTP.CD';
    private const IND_INFLATION  = 'FP.CPI.TOTL.ZG';
    private const IND_POPULATION = 'SP.POP.TOTL';

    // ── Public API ─────────────────────────────────────────────────

    /**
     * Get latest GDP (USD), Inflation (%), Population for a country.
     * Returns null fields when data is unavailable, never throws.
     */
    public function getCountryIndicators(string $iso2Code): array
    {
        $cacheKey = "wb_indicators_{$iso2Code}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($iso2Code) {
            $gdp        = $this->fetchLatestValue($iso2Code, self::IND_GDP);
            $inflation  = $this->fetchLatestValue($iso2Code, self::IND_INFLATION);
            $population = $this->fetchLatestValue($iso2Code, self::IND_POPULATION);

            return [
                'gdp'        => $gdp,
                'inflation'  => $inflation,
                'population' => $population,
            ];
        });
    }

    /**
     * Get GDP trend for Chart.js (last N years, oldest → newest).
     */
    public function getGdpTrend(string $iso2Code, int $years = 5): array
    {
        $cacheKey = "wb_gdp_trend_{$iso2Code}_{$years}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($iso2Code, $years) {
            return $this->fetchTrend($iso2Code, self::IND_GDP, $years);
        });
    }

    /**
     * Get Inflation trend for Chart.js (last N years, oldest → newest).
     */
    public function getInflationTrend(string $iso2Code, int $years = 5): array
    {
        $cacheKey = "wb_inflation_trend_{$iso2Code}_{$years}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($iso2Code, $years) {
            return $this->fetchTrend($iso2Code, self::IND_INFLATION, $years);
        });
    }

    /**
     * Get Population trend for Chart.js.
     */
    public function getPopulationTrend(string $iso2Code, int $years = 5): array
    {
        $cacheKey = "wb_pop_trend_{$iso2Code}_{$years}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($iso2Code, $years) {
            return $this->fetchTrend($iso2Code, self::IND_POPULATION, $years);
        });
    }

    // ── Private helpers ────────────────────────────────────────────

    /**
     * Fetch the most recent non-null value for a single indicator.
     * World Bank often has null for the current year; we scan up to
     * mrv=5 records to find the first non-null value.
     */
    private function fetchLatestValue(string $iso2Code, string $indicator): ?float
    {
        $data = $this->callApi($iso2Code, $indicator, 5);
        if (empty($data)) return null;

        foreach ($data as $record) {
            if (isset($record['value']) && $record['value'] !== null) {
                return (float) $record['value'];
            }
        }
        return null;
    }

    /**
     * Fetch N years of data and return Chart.js-ready labels + values.
     * Returned in chronological order (oldest first).
     */
    private function fetchTrend(string $iso2Code, string $indicator, int $years): array
    {
        $data = $this->callApi($iso2Code, $indicator, $years);
        if (empty($data)) {
            return ['labels' => [], 'values' => []];
        }

        // API returns newest first — reverse to get chronological order
        $data   = array_reverse($data);
        $labels = [];
        $values = [];

        foreach ($data as $record) {
            if (!isset($record['date'])) continue;
            $labels[] = (string) $record['date'];
            $values[] = isset($record['value']) && $record['value'] !== null
                ? round((float) $record['value'], 2)
                : null;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    /**
     * Call the World Bank API and return the data array.
     * Response shape: [ {metadata_object}, [ ...records ] ]
     */
    private function callApi(string $iso2Code, string $indicator, int $mrv): array
    {
        $iso2Code = strtoupper(trim($iso2Code));
        $url      = self::BASE_URL . "/{$iso2Code}/indicator/{$indicator}";

        try {
            $response = Http::timeout(self::TIMEOUT)
                ->retry(self::RETRY_TIMES, self::RETRY_SLEEP)
                ->get($url, [
                    'format'   => 'json',
                    'mrv'      => $mrv,
                    'per_page' => $mrv,
                ]);

            if ($response->failed()) {
                Log::warning("WorldBank API failed [{$indicator}/{$iso2Code}]: HTTP {$response->status()}");
                return [];
            }

            $body = $response->json();

            // Validate expected [ meta, data ] structure
            if (!is_array($body) || count($body) < 2 || !is_array($body[1])) {
                // Could be an error object like [{"message": [...]}]
                Log::warning("WorldBank API unexpected response [{$indicator}/{$iso2Code}]");
                return [];
            }

            return $body[1]; // array of data records

        } catch (\Exception $e) {
            Log::warning("WorldBank API exception [{$indicator}/{$iso2Code}]: " . $e->getMessage());
            return [];
        }
    }

    // ── Static formatting helpers (used in Service/Blade) ──────────

    /**
     * Format GDP value to human-readable string.
     * e.g. 1_445_642_584_163 → "1.45 Trillion USD"
     */
    public static function formatGdp(?float $value): string
    {
        if ($value === null) return 'N/A';
        if ($value >= 1_000_000_000_000) {
            return number_format($value / 1_000_000_000_000, 2) . ' Trillion USD';
        }
        if ($value >= 1_000_000_000) {
            return number_format($value / 1_000_000_000, 2) . ' Billion USD';
        }
        if ($value >= 1_000_000) {
            return number_format($value / 1_000_000, 2) . ' Million USD';
        }
        return '$' . number_format($value, 0);
    }

    /**
     * Format Population to human-readable string.
     * e.g. 284_000_000 → "284.0 Million"
     */
    public static function formatPopulation(?float $value): string
    {
        if ($value === null) return 'N/A';
        if ($value >= 1_000_000_000) {
            return number_format($value / 1_000_000_000, 2) . ' Billion';
        }
        if ($value >= 1_000_000) {
            return number_format($value / 1_000_000, 1) . ' Million';
        }
        if ($value >= 1_000) {
            return number_format($value / 1_000, 1) . ' Thousand';
        }
        return number_format((int) $value);
    }

    /**
     * Format Inflation to readable percentage string.
     */
    public static function formatInflation(?float $value): string
    {
        if ($value === null) return 'N/A';
        return number_format($value, 1) . '%';
    }
}
