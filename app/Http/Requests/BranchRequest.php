<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'branch_name'       => ['required', 'string', 'max:200'],
            'contact_person_id' => ['nullable', 'exists:persons,id'],
            'phone_1'           => ['nullable', 'string', 'max:20'],
            'address'           => ['nullable', 'string'],
            'status'            => ['required', 'in:active,inactive'],
        ];
    }
}
