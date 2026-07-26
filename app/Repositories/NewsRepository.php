<?php

namespace App\Repositories;

use App\Models\NewsArticle;

class NewsRepository implements NewsRepositoryInterface
{
    public function updateOrCreate(array $attributes, array $values)
    {
        return NewsArticle::updateOrCreate($attributes, $values);
    }

    /**
     * Paginated list — newest first, optional country filter.
     */
    public function getPaginated(int $perPage = 12, ?int $countryId = null)
    {
        $query = NewsArticle::with('country')
            ->where('status', 'Active')
            ->orderByDesc('published_at');

        if ($countryId) {
            $query->where('country_id', $countryId);
        }

        return $query->paginate($perPage);
    }

    /**
     * Delete all GNews topic feed articles (country_id IS NULL) so a fresh
     * sync replaces them cleanly without touching country-linked articles.
     */
    public function deleteGlobalFeed(): void
    {
        NewsArticle::whereNull('country_id')->delete();
    }

    /**
     * Count distinct sources in current page collection.
     */
    public function countDistinctSources(): int
    {
        return NewsArticle::whereNotNull('source_name')
            ->where('status', 'Active')
            ->distinct('source_name')
            ->count('source_name');
    }
}
