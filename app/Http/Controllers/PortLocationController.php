<?php

namespace App\Http\Controllers;

use App\Services\PortService;
use Illuminate\Http\Request;

class PortLocationController extends Controller
{
    protected $portService;

    public function __construct(PortService $portService)
    {
        $this->portService = $portService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'country_id', 'status']);
        
        $mapData = $this->portService->getMapData($filters);
        $countries = $this->portService->getAllCountries();

        return view('port_location.index', [
            'ports' => $mapData['ports'],
            'summary' => $mapData['summary'],
            'countries' => $countries,
            'filters' => $filters,
        ]);
    }
}
