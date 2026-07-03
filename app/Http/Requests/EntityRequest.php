<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EntityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:200'],
            'type'     => ['required', 'in:Lab,Hospital,Clinic,Other'],
            'phone_1'  => ['nullable', 'string', 'max:20'],
            'phone_2'  => ['nullable', 'string', 'max:20'],
            'email'    => ['nullable', 'email', 'max:100'],
            'address'  => ['nullable', 'string'],
            'district' => ['nullable', 'string', 'max:50'],
            'state'    => ['nullable', 'string', 'max:50'],
            'status'   => ['required', 'in:active,inactive,blacklisted'],
            'notes'    => ['nullable', 'string'],
        ];
    }
}
