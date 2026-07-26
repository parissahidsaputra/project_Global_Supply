<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Port;
use App\Models\Country;
use Illuminate\Http\Request;

class PortController extends Controller
{
    public function index(Request $request)
    {
        $query = Port::with('country')->latest();

        if ($search = $request->input('search')) {
            $query->where(fn($q) =>
                $q->where('port_name', 'like', "%{$search}%")
                  ->orWhere('port_code', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
            );
        }
        if ($countryId = $request->input('country_id')) {
            $query->where('country_id', $countryId);
        }

        $ports     = $query->paginate(15)->withQueryString();
        $countries = Country::orderBy('country_name')->get(['id', 'country_name']);

        return view('admin.ports.index', compact('ports', 'countries', 'search'));
    }

    public function create()
    {
        $countries = Country::orderBy('country_name')->get(['id', 'country_name', 'latitude', 'longitude']);
        return view('admin.ports.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'port_code'  => 'required|string|max:20|unique:ports,port_code',
            'port_name'  => 'required|string|max:255',
            'city'       => 'nullable|string|max:255',
            'latitude'   => 'nullable|numeric|between:-90,90',
            'longitude'  => 'nullable|numeric|between:-180,180',
            'status'     => 'required|in:Active,Inactive',
        ]);

        Port::create($data);

        return redirect()->route('admin.ports.index')
            ->with('success', 'Port created successfully.');
    }

    public function edit(Port $port)
    {
        $countries = Country::orderBy('country_name')->get(['id', 'country_name', 'latitude', 'longitude']);
        return view('admin.ports.edit', compact('port', 'countries'));
    }

    public function update(Request $request, Port $port)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'port_code'  => "required|string|max:20|unique:ports,port_code,{$port->id}",
            'port_name'  => 'required|string|max:255',
            'city'       => 'nullable|string|max:255',
            'latitude'   => 'nullable|numeric|between:-90,90',
            'longitude'  => 'nullable|numeric|between:-180,180',
            'status'     => 'required|in:Active,Inactive',
        ]);

        $port->update($data);

        return redirect()->route('admin.ports.index')
            ->with('success', 'Port updated successfully.');
    }

    public function destroy(Port $port)
    {
        $port->delete();
        return redirect()->route('admin.ports.index')
            ->with('success', 'Port deleted successfully.');
    }
}
