<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'origin_country_id'      => 'required|exists:countries,id',
            'origin_port_id'         => [
                'required',
                'different:destination_port_id',
                Rule::exists('ports', 'id')->where('country_id', $this->input('origin_country_id')),
            ],
            'destination_country_id' => 'required|exists:countries,id',
            'destination_port_id'    => [
                'required',
                'different:origin_port_id',
                Rule::exists('ports', 'id')->where('country_id', $this->input('destination_country_id')),
            ],
            'cargo_type'             => 'required|string|max:100',
            'cargo_description'      => 'nullable|string|max:2000',
            'departure_date'         => 'required|date',
            'estimated_arrival'      => 'required|date|after:departure_date',
            'shipment_status'        => 'required|in:Planning,In Transit,Delivered,Delayed,Cancelled',
        ];
    }

    public function messages(): array
    {
        return [
            'origin_port_id.different'              => 'Origin port and destination port must be different.',
            'origin_port_id.exists'                 => 'The selected origin port does not belong to the chosen origin country.',
            'destination_port_id.different'         => 'Origin port and destination port must be different.',
            'destination_port_id.exists'            => 'The selected destination port does not belong to the chosen destination country.',
            'estimated_arrival.after'               => 'Estimated arrival must be after the departure date.',
        ];
    }
}
