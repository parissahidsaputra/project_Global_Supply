<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Repositories\NewsRepositoryInterface;
use App\Repositories\CountryRepositoryInterface;
use Exception;
use Carbon\Carbon;

class NewsService
{
    protected NewsRepositoryInterface   $newsRepository;
    protected CountryRepositoryInterface $countryRepository;

    protected string $baseUrl;
    protected string $apiKey;

    private const SUPPLY_CHAIN_TOPICS = [
        'global supply chain',
        'shipping logistics',
        'international trade',
        'port congestion',
        'maritime shipping',
        'cargo shipping',
        'supply chain disruption',
        'freight shipping',
        'import export economy',
        'geopolitics trade',
    ];

    private const CACHE_KEY = 'gnews_feed';
    private const CACHE_TTL = 360; // minutes

    public function __construct(
        NewsRepositoryInterface   $newsRepository,
        CountryRepositoryInterface $countryRepository
    ) {
        $this->newsRepository    = $newsRepository;
        $this->countryRepository = $countryRepository;
        $this->baseUrl           = rtrim(config('services.news.base_url', 'https://gnews.io/api/v4'), '/');
        $this->apiKey            = (string) config('services.news.key', '');
    }

    // ── Read ─────────────────────────────────────────────────────────

    public function getPaginated(int $perPage = 12)
    {
        return $this->newsRepository->getPaginated($perPage);
    }

    // ── Sync: GNews Topic Feed ────────────────────────────────────────

    public function syncNews(): array
    {
        Log::info('[GNews] ========== syncNews() START ==========');
        Log::info('[GNews] baseUrl  = ' . $this->baseUrl);
        Log::info('[GNews] apiKey   = ' . (empty($this->apiKey) ? '(EMPTY)' : substr($this->apiKey, 0, 8) . '...'));

        $apiKey = $this->apiKey;

        // Validate key
        if (empty($apiKey) || $apiKey === 'YOUR_API_KEY') {
            $msg = 'GNEWS_API_KEY is not configured or still set to placeholder.';
            Log::error('[GNews] ' . $msg);
            return ['success' => false, 'message' => $msg, 'count' => 0];
        }

        $articles     = [];
        $seenUrls     = [];
        $fetchedCount = 0;

        // Pick up to 3 topics per sync to stay within free-tier quota
        $topics = collect(self::SUPPLY_CHAIN_TOPICS)->shuffle()->take(3)->values();

        Log::info('[GNews] Topics selected: ' . $topics->implode(', '));

        foreach ($topics as $topic) {
            $requestUrl    = "{$this->baseUrl}/search";
            $requestParams = [
                'q'       => '"' . $topic . '"',
                'apikey'  => $apiKey,
                'lang'    => 'en',
                'max'     => 10,
                'sortby'  => 'publishedAt',
            ];

            // Log request (mask key in params)
            $logParams = $requestParams;
            $logParams['apikey'] = substr($apiKey, 0, 8) . '...';
            Log::info('[GNews] REQUEST', [
                'topic'  => $topic,
                'url'    => $requestUrl,
                'params' => $logParams,
            ]);

            try {
                $response = Http::withoutVerifying()  // avoids SSL issues on local Laragon
                    ->timeout(20)
                    ->connectTimeout(10)
                    ->retry(2, 1000)
                    ->get($requestUrl, $requestParams);

                Log::info('[GNews] RESPONSE', [
                    'topic'  => $topic,
                    'status' => $response->status(),
                    'body'   => substr($response->body(), 0, 1000), // first 1000 chars
                ]);

                if (!$response->successful()) {
                    Log::error('[GNews] ERROR - non-2xx response', [
                        'topic'  => $topic,
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);
                    continue;
                }

                $json    = $response->json();
                $fetched = $json['articles'] ?? null;

                // Validate structure
                if (!is_array($fetched)) {
                    Log::error('[GNews] Unexpected response structure — "articles" key missing or not array', [
                        'topic' => $topic,
                        'keys'  => is_array($json) ? array_keys($json) : gettype($json),
                        'body'  => substr($response->body(), 0, 500),
                    ]);
                    continue;
                }

                Log::info('[GNews] Articles in response: ' . count($fetched) . ' for topic: ' . $topic);

                foreach ($fetched as $a) {
                    $url = $a['url'] ?? '';
                    if (!$url || !str_starts_with($url, 'http')) {
                        Log::warning('[GNews] Skipped article — missing or invalid URL', ['title' => $a['title'] ?? '(no title)']);
                        continue;
                    }
                    if (in_array($url, $seenUrls)) continue;
                    $seenUrls[] = $url;
                    $articles[] = $a;
                    $fetchedCount++;
                }

            } catch (Exception $e) {
                Log::error('[GNews] EXCEPTION during request', [
                    'topic'   => $topic,
                    'message' => $e->getMessage(),
                    'trace'   => $e->getTraceAsString(),
                ]);
            }
        }

        Log::info('[GNews] Total unique articles collected: ' . $fetchedCount);

        if (empty($articles)) {
            $msg = 'GNews returned no valid articles. Check log for details.';
            Log::error('[GNews] ' . $msg);
            return ['success' => false, 'message' => $msg, 'count' => 0];
        }

        // ── Persist ────────────────────────────────────────────────
        try {
            DB::beginTransaction();

            // Remove old global feed articles
            $this->newsRepository->deleteGlobalFeed();

            $saved = 0;
            foreach ($articles as $a) {
                $articleUrl = $a['url'] ?? null;
                $imageUrl   = $a['image'] ?? null;
                $sourceName = $a['source']['name'] ?? null;
                $sentiment  = $this->detectSentiment($a['title'] ?? '', $a['description'] ?? '');

                try {
                    $this->newsRepository->updateOrCreate(
                        ['url' => $articleUrl],
                        [
                            'country_id'  => null,
                            'title'       => mb_substr($a['title'] ?? 'Untitled', 0, 255),
                            'description' => $a['description'] ?? null,
                            'content'     => $a['content']     ?? null,
                            'source'      => mb_substr($sourceName ?? 'Unknown', 0, 255),
                            'source_name' => mb_substr($sourceName ?? 'Unknown', 0, 255),
                            'author'      => mb_substr($a['author'] ?? '', 0, 255) ?: null,
                            'url'         => $articleUrl,
                            'article_url' => $articleUrl,
                            'image_url'   => $imageUrl,
                            'sentiment'   => $sentiment,
                            'published_at'=> isset($a['publishedAt'])
                                ? Carbon::parse($a['publishedAt'])
                                : now(),
                            'status'      => 'Active',
                        ]
                    );
                    $saved++;
                    Log::info('[GNews] Saved: ' . mb_substr($a['title'] ?? '', 0, 80));
                } catch (Exception $e) {
                    Log::error('[GNews] DB save failed', [
                        'title'   => $a['title'] ?? '',
                        'url'     => $articleUrl,
                        'message' => $e->getMessage(),
                    ]);
                }
            }

            DB::commit();
            Cache::forget(self::CACHE_KEY);

            $msg = "GNews sync complete — {$saved} of {$fetchedCount} articles saved.";
            Log::info('[GNews] ' . $msg);
            Log::info('[GNews] ========== syncNews() END ==========');

            return ['success' => true, 'message' => $msg, 'count' => $saved];

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('[GNews] CRITICAL DB error', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            return [
                'success' => false,
                'message' => 'Sync failed (DB): ' . $e->getMessage(),
                'count'   => 0,
            ];
        }
    }

    // ── Per-country sync (preserves existing behaviour) ───────────────

    public function syncNewsByCountry(): array
    {
        $apiKey = $this->apiKey;

        if (empty($apiKey) || $apiKey === 'YOUR_API_KEY') {
            return ['success' => false, 'message' => 'API key not configured.', 'count' => 0];
        }

        $countries   = $this->countryRepository->getAll()->where('status', 'Active');
        $syncedCount = 0;
        $keywords    = '"Supply Chain" OR "Logistics" OR "Shipping" OR "Trade" OR "Port" OR "Import" OR "Export"';

        foreach ($countries as $country) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(15)
                    ->retry(2, 800)
                    ->get("{$this->baseUrl}/search", [
                        'q'      => '"' . $country->country_name . '" AND (' . $keywords . ')',
                        'apikey' => $apiKey,
                        'lang'   => 'en',
                        'max'    => 5,
                        'sortby' => 'publishedAt',
                    ]);

                if (!$response->successful()) continue;

                $fetched = $response->json('articles') ?? [];

                DB::beginTransaction();
                \App\Models\NewsArticle::where('country_id', $country->id)->delete();

                foreach (array_slice($fetched, 0, 5) as $a) {
                    $articleUrl = $a['url'] ?? null;
                    if (!$articleUrl || !str_starts_with($articleUrl, 'http')) continue;

                    $this->newsRepository->updateOrCreate(
                        ['url' => $articleUrl, 'country_id' => $country->id],
                        [
                            'country_id'  => $country->id,
                            'title'       => mb_substr($a['title'] ?? 'Untitled', 0, 255),
                            'description' => $a['description'] ?? null,
                            'content'     => $a['content']     ?? null,
                            'source'      => mb_substr($a['source']['name'] ?? 'Unknown', 0, 255),
                            'source_name' => mb_substr($a['source']['name'] ?? 'Unknown', 0, 255),
                            'author'      => mb_substr($a['author'] ?? '', 0, 255) ?: null,
                            'url'         => $articleUrl,
                            'article_url' => $articleUrl,
                            'image_url'   => $a['image'] ?? null,
                            'sentiment'   => $this->detectSentiment($a['title'] ?? '', $a['description'] ?? ''),
                            'published_at'=> isset($a['publishedAt']) ? Carbon::parse($a['publishedAt']) : now(),
                            'status'      => 'Active',
                        ]
                    );
                }
                DB::commit();
                $syncedCount++;
            } catch (Exception $e) {
                DB::rollBack();
                Log::warning("[GNews] Country sync failed for {$country->country_name}: " . $e->getMessage());
            }
        }

        Cache::forget(self::CACHE_KEY);
        return ['success' => true, 'message' => "Synced {$syncedCount} countries.", 'count' => $syncedCount];
    }

    // ── Sentiment detection ───────────────────────────────────────────

    private function detectSentiment(string $title, string $desc): string
    {
        $text = strtolower($title . ' ' . $desc);

        $positiveWords = ['growth', 'boost', 'surge', 'recover', 'profit', 'gain', 'improve',
                          'expand', 'rise', 'strong', 'success', 'record', 'increase', 'positive'];
        $negativeWords = ['disruption', 'delay', 'crisis', 'conflict', 'strike', 'sanction',
                          'war', 'ban', 'collapse', 'fall', 'drop', 'loss', 'risk', 'warning',
                          'shortage', 'inflation', 'recession', 'decline', 'embargo', 'protest'];

        $posScore = 0;
        $negScore = 0;
        foreach ($positiveWords as $w) { if (str_contains($text, $w)) $posScore++; }
        foreach ($negativeWords as $w) { if (str_contains($text, $w)) $negScore++; }

        if ($posScore > $negScore) return 'positive';
        if ($negScore > $posScore) return 'negative';
        return 'neutral';
    }
}
