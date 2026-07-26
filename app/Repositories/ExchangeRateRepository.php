<?php

namespace App\Repositories;

use App\Models\ExchangeRate;

class ExchangeRateRepository implements ExchangeRateRepositoryInterface
{
    public function updateOrCreate(array $attributes, array $values)
    {
        return ExchangeRate::updateOrCreate($attributes, $values);
    }

    public function getPaginated(int $perPage = 10)
    {
        return ExchangeRate::with('country')->paginate($perPage);
    }

    public function getAllWithCountry()
    {
        return ExchangeRate::with('country')
            ->whereHas('country', fn($q) => $q->where('status', 'Active'))
            ->get();
    }

    public function findByCountry(int $countryId): ?\App\Models\ExchangeRate
    {
        return ExchangeRate::where('country_id', $countryId)
            ->latest('updated_at')
            ->first();
    }
}
