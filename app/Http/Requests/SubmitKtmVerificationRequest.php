<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitKtmVerificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('access-student-dashboard');
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'nim' => ['required', 'string', 'regex:/^[0-9]{5,30}$/'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.regex' => 'NIM harus terdiri dari 5 sampai 30 angka.',
            'foto.required' => 'Unggah foto KTM.',
        ];
    }
}
