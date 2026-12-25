<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRecipient extends FormRequest
{
    public function authorize(): bool
    {
        return true; // role middleware and RecipientPolicy protect this
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'wallet_type' => ['required', 'in:instapay,vodafone_cash'],
            // simulation only: real wallet numbers are refused
            'wallet_number' => ['required', 'regex:/^DEMO-[0-9A-Za-z]{1,20}$/'],
        ];

        if ($this->isMethod('post')) {
            $rules['email'] = ['required', 'email', 'max:150', 'unique:users,email'];
            $rules['password'] = ['required', 'string', 'min:8'];
        }

        return $rules;
    }
}
