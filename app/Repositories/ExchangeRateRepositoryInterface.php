<?php

namespace App\Repositories;

interface ExchangeRateRepositoryInterface
{
    public function updateOrCreate(array $attributes, array $values);
    public function getPaginated(int $perPage = 10);

    /**
     * Return all exchange rates keyed by country_id for fast lookup.
     * Returns a Collection of ExchangeRate models with their country.
     */
    public function getAllWithCountry();

    /**
     * Find the latest exchange rate for a given country_id.
     */
    public function findByCountry(int $countryId): ?\App\Models\ExchangeRate;
}

