<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:200'],
            'description'   => ['nullable', 'string'],
            'default_price' => ['required', 'numeric', 'min:0'],
            'amc_eligible'  => ['nullable', 'boolean'],
            'status'        => ['required', 'in:active,discontinued'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'amc_eligible' => $this->boolean('amc_eligible'),
        ]);
    }
}
