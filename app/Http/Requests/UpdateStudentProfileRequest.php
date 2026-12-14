<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentProfileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => strtolower(trim($this->input('email')))]);
        }
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:254', Rule::unique(User::class)->ignore($this->user())],
            'password' => [
                Rule::excludeIf($this->input('email') === $this->user()->email),
                'required', 'string', 'max:4096', 'current_password',
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Masukkan nama.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Masukkan alamat email.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.max' => 'Email maksimal 254 karakter.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Masukkan kata sandi saat ini untuk mengubah email.',
            'password.current_password' => 'Kata sandi saat ini salah.',
            'password.max' => 'Kata sandi terlalu panjang.',
        ];
    }
}
