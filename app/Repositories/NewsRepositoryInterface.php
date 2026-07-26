<?php

namespace App\Repositories;

interface NewsRepositoryInterface
{
    public function updateOrCreate(array $attributes, array $values);

    public function getPaginated(int $perPage = 12, ?int $countryId = null);

    public function deleteGlobalFeed(): void;

    public function countDistinctSources(): int;
}
