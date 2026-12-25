<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendTransfer extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['payout_reference' => ['required', 'string', 'max:50']];
    }
}
