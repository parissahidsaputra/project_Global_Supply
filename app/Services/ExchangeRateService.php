<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Repositories\ExchangeRateRepositoryInterface;
use App\Repositories\CountryRepositoryInterface;
use Exception;
use Carbon\Carbon;

class ExchangeRateService
{
    protected $exchangeRateRepository;
    protected $countryRepository;
    protected $apiUrl;

    public function __construct(ExchangeRateRepositoryInterface $exchangeRateRepository, CountryRepositoryInterface $countryRepository)
    {
        $this->exchangeRateRepository = $exchangeRateRepository;
        $this->countryRepository = $countryRepository;
        // Using open.er-api.com as it provides free latest rates without requiring an API key.
        $this->apiUrl = 'https://open.er-api.com/v6/latest/USD';
    }

    public function getPaginated(int $perPage = 10)
    {
        return $this->exchangeRateRepository->getPaginated($perPage);
    }

    /**
     * Compare exchange rates between two countries.
     *
     * Returns an array with:
     *  - country_a / country_b   : country + rate data
     *  - cross_ab / cross_ba     : calculated cross-rates
     *  - usd_comparison          : both rates vs USD
     *  - risk_level              : LOW / MEDIUM / HIGH
     *  - risk_reason             : human-readable explanation
     *  - last_updated            : timestamp of the most recent rate record
     *
     * Returns ['error' => string] if data is missing.
     */
    public function compareCurrencies(int $countryIdA, int $countryIdB): array
    {
        if ($countryIdA === $countryIdB) {
            return ['error' => 'same_country'];
        }

        $rateA = $this->exchangeRateRepository->findByCountry($countryIdA);
        $rateB = $this->exchangeRateRepository->findByCountry($countryIdB);

        if (!$rateA || !$rateA->country) {
            return ['error' => 'no_data_a'];
        }
        if (!$rateB || !$rateB->country) {
            return ['error' => 'no_data_b'];
        }

        // Both rates are stored as "1 USD = X currency"
        // Cross-rate: 1 A = ? B  →  rateB / rateA
        $valA    = (float) $rateA->exchange_rate;   // USD → A
        $valB    = (float) $rateB->exchange_rate;   // USD → B

        // Avoid division by zero
        $crossAB = $valA > 0 ? round($valB / $valA, 6) : null;  // 1 A = ? B
        $crossBA = $valB > 0 ? round($valA / $valB, 6) : null;  // 1 B = ? A

        // Risk: ratio of the two USD rates
        $ratio = ($valA > 0 && $valB > 0) ? max($valA, $valB) / min($valA, $valB) : null;
        if ($ratio === null)          { $riskLevel = 'LOW';    $riskReason = 'currency.risk_no_data'; }
        elseif ($ratio < 10)          { $riskLevel = 'LOW';    $riskReason = 'currency.risk_low';    }
        elseif ($ratio < 100)         { $riskLevel = 'MEDIUM'; $riskReason = 'currency.risk_medium'; }
        else                          { $riskLevel = 'HIGH';   $riskReason = 'currency.risk_high';   }

        $lastUpdated = $rateA->updated_at->gt($rateB->updated_at)
            ? $rateB->updated_at
            : $rateA->updated_at;

        return [
            'country_a' => [
                'id'            => $rateA->country->id,
                'name'          => $rateA->country->country_name,
                'flag'          => $rateA->country->flag_url,
                'currency_code' => $rateA->target_currency,
                'rate_vs_usd'   => $valA,
                'rate_formatted'=> number_format($valA, 4),
            ],
            'country_b' => [
                'id'            => $rateB->country->id,
                'name'          => $rateB->country->country_name,
                'flag'          => $rateB->country->flag_url,
                'currency_code' => $rateB->target_currency,
                'rate_vs_usd'   => $valB,
                'rate_formatted'=> number_format($valB, 4),
            ],
            'cross_ab'     => $crossAB !== null ? number_format($crossAB, 6) : null,  // 1 A = ? B
            'cross_ba'     => $crossBA !== null ? number_format($crossBA, 6) : null,  // 1 B = ? A
            'risk_level'   => $riskLevel,
            'risk_reason'  => $riskReason,
            'last_updated' => $lastUpdated,
        ];
    }

    public function syncExchangeRates()
    {
        Log::info('Started Exchange Rate API synchronization (open.er-api.com).');

        try {
            // Fetch all exchange rates at once
            $response = Http::timeout(30)
                ->connectTimeout(10)
                ->retry(3, 1000)
                ->get($this->apiUrl);

            if ($response->failed()) {
                Log::error('Exchange Rate API failed to fetch global rates. Status: ' . $response->status());
                return [
                    'success' => false,
                    'message' => 'Failed to fetch rates from API. HTTP Status: ' . $response->status()
                ];
            }

            $data = $response->json();

            if (!isset($data['rates']) || !is_array($data['rates'])) {
                Log::error('Exchange Rate API returned invalid format (missing rates).');
                return [
                    'success' => false,
                    'message' => 'API returned invalid format.'
                ];
            }

            $rates = $data['rates'];
            $countries = $this->countryRepository->getAll();
            $syncedCount = 0;
            $skippedCount = 0;

            foreach ($countries as $country) {
                if ($country->status !== 'Active') {
                    continue;
                }

                $currencyCode = $country->currency_code;

                if (!$currencyCode || !isset($rates[$currencyCode])) {
                    Log::warning("Skipping {$country->country_name}: Currency code '{$currencyCode}' not found in API response.");
                    $skippedCount++;
                    continue;
                }

                try {
                    DB::beginTransaction();

                    $this->exchangeRateRepository->updateOrCreate(
                        ['country_id' => $country->id],
                        [
                            'base_currency' => 'USD',
                            'target_currency' => $currencyCode,
                            'exchange_rate' => $rates[$currencyCode],
                            'exchange_date' => Carbon::now(),
                            'status' => 'Active',
                        ]
                    );

                    DB::commit();
                    $syncedCount++;
                } catch (Exception $e) {
                    DB::rollBack();
                    Log::error("Exception syncing exchange rates for {$country->country_name}: " . $e->getMessage());
                }
            }

            Log::info("Successfully synced exchange rates for {$syncedCount} countries. Skipped {$skippedCount} countries.");

            return [
                'success' => true,
                'message' => "Successfully synced exchange rates for {$syncedCount} countries. (Skipped {$skippedCount})",
                'count' => $syncedCount
            ];

        } catch (Exception $e) {
            Log::error('Critical error during Exchange Rate API sync: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during exchange rate synchronization: ' . $e->getMessage()
            ];
        }
    }
}
