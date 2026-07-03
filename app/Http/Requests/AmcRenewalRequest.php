<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AmcRenewalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'renewal_date'    => ['required', 'date'],
            'amount_charged'  => ['required', 'numeric', 'min:0'],
            'amount_paid'     => ['required', 'numeric', 'min:0', 'lte:amount_charged'],
            'valid_from'      => ['nullable', 'date'],
            'valid_until'     => ['nullable', 'date', 'after_or_equal:valid_from'],
            'payment_mode'    => ['required', 'in:Cash,UPI,Bank Transfer,Cheque'],
            'receipt_number'  => ['nullable', 'string', 'max:50'],
            'notes'           => ['nullable', 'string'],
        ];
    }
}
