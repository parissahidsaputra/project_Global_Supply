<?php

namespace App\Repositories;

use App\Models\WeatherData;

class WeatherRepository implements WeatherRepositoryInterface
{
    public function updateOrCreate(array $attributes, array $values)
    {
        return WeatherData::updateOrCreate($attributes, $values);
    }

    public function getPaginated(int $perPage = 10, ?string $search = null)
    {
        $query = WeatherData::with('country');

        if ($search) {
            $query->whereHas('country', function ($q) use ($search) {
                $q->where('country_name', 'like', "%{$search}%")
                  ->orWhere('iso2_code', 'like', "%{$search}%")
                  ->orWhere('iso3_code', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }
}
