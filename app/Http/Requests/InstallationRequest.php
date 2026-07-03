<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstallationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id'       => ['required', 'exists:products,id'],
            'install_date'     => ['nullable', 'date'],
            'sale_price'       => ['required', 'numeric', 'min:0'],
            'amc_amount'       => ['required', 'numeric', 'min:0'],
            'amc_start_date'   => ['nullable', 'date'],
            'amc_expiry_date'  => ['nullable', 'date', 'after_or_equal:amc_start_date'],
            'special_settings' => ['nullable', 'string'],
            'features_enabled' => ['nullable', 'string'],
            'notes'            => ['nullable', 'string'],
            'status'           => ['required', 'in:active,inactive'],
        ];
    }
}
