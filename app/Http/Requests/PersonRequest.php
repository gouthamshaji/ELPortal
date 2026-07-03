<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:200'],
            'phone_1'  => ['nullable', 'string', 'max:20'],
            'phone_2'  => ['nullable', 'string', 'max:20'],
            'email'    => ['nullable', 'email', 'max:100'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'notes'    => ['nullable', 'string'],
            'status'   => ['required', 'in:active,inactive'],
        ];
    }
}
