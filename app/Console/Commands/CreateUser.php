<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CreateUser extends Command
{
    protected $signature = 'bookswapping:user-create {role : admin atau mahasiswa}';

    protected $description = 'Buat akun BookSwapping dengan kata sandi dari prompt tersembunyi';

    public function handle(): int
    {
        $role = UserRole::tryFrom($this->argument('role'));

        if ($role === null || ! $this->input->isInteractive()) {
            $this->error('Jalankan secara interaktif dengan peran admin atau mahasiswa.');

            return self::FAILURE;
        }

        $validator = Validator::make([
            'name' => trim((string) $this->ask('Nama')),
            'email' => Str::lower(trim((string) $this->ask('Email'))),
            'password' => $this->secret('Kata sandi'),
            'password_confirmation' => $this->secret('Ulangi kata sandi'),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:254', Rule::unique(User::class)],
            'password' => ['required', 'string', 'min:12', 'confirmed', 'max:72', function (string $attribute, string $value, \Closure $fail): void {
                if (strlen($value) > 72) {
                    $fail('Kata sandi maksimal 72 byte.');
                }
            }],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Alamat email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Kata sandi minimal 12 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $user = new User($validator->safe()->only(['name', 'email', 'password']));
        $user->role = $role;

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            $this->error('Email sudah digunakan.');

            return self::FAILURE;
        }

        $this->info("Akun {$role->label()} berhasil dibuat.");

        return self::SUCCESS;
    }
}
