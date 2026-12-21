<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        $book = $this->route('book');

        return $book === null || $book->user_id === $this->user()->id;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'pengarang' => ['required', 'string', 'max:150'],
            'kondisi' => ['required', 'in:baru,baik,cukup,rusak_ringan'],
            'deskripsi_kondisi' => ['required', 'string', 'max:2000'],
            'tipe_penawaran' => ['required', 'in:hibah,barter'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
