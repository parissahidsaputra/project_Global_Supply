<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ExchangeRateService;
use App\Models\Country;

class CurrencyController extends Controller
{
    protected $exchangeRateService;

    public function __construct(ExchangeRateService $exchangeRateService)
    {
        $this->exchangeRateService = $exchangeRateService;
    }

    public function index()
    {
        $exchangeRates = $this->exchangeRateService->getPaginated(10);
        return view('currency.index', compact('exchangeRates'));
    }

    public function sync()
    {
        $result = $this->exchangeRateService->syncExchangeRates();
        
        if ($result['success']) {
            return redirect()->route('currency.index')->with('success', $result['message']);
        }
        
        return redirect()->route('currency.index')->with('error', $result['message']);
    }

    /**
     * Show the currency comparison form.
     */
    public function compare()
    {
        $countries = Country::where('status', 'Active')
            ->orderBy('country_name')
            ->get(['id', 'country_name', 'iso2_code', 'currency_code', 'flag_url']);

        return view('currency.compare', compact('countries'));
    }

    /**
     * Process the comparison — called via AJAX or standard POST.
     */
    public function doCompare(Request $request)
    {
        $request->validate([
            'country_a' => 'required|integer|exists:countries,id',
            'country_b' => 'required|integer|exists:countries,id',
        ]);

        $countryIdA = (int) $request->input('country_a');
        $countryIdB = (int) $request->input('country_b');

        $result = $this->exchangeRateService->compareCurrencies($countryIdA, $countryIdB);

        // If called via AJAX return JSON, otherwise redirect back with data
        if ($request->wantsJson() || $request->ajax()) {
            if (isset($result['error'])) {
                return response()->json(['error' => $result['error']], 422);
            }
            return response()->json($result);
        }

        // Standard form POST — pass result back to blade via session flash
        if (isset($result['error'])) {
            return back()->withInput()->with('compare_error', $result['error']);
        }

        return back()->withInput()->with('compare_result', $result);
    }
}
