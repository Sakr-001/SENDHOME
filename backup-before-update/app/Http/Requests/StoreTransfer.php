<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransfer extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'recipient_id' => ['required', Rule::exists('recipients', 'id')->where('sender_id', $this->user()->id)],
            'usd_amount' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:5000'],
        ];
    }
}
