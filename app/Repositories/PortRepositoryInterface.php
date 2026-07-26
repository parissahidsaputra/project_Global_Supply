<?php

namespace App\Repositories;

interface PortRepositoryInterface
{
    public function getPaginated(array $filters, int $perPage = 10);
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function getAllCountries();
    public function getAllForMap(array $filters = []);
    public function getAll();
    public function getByCountry(int $countryId);
}
