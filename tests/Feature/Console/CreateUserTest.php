<?php

namespace Tests\Feature\Console;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateUserTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_command_creates_an_admin_with_a_hashed_password(): void
    {
        $password = 'contoh-sandi-lokal';

        $this->artisan('bookswapping:user-create', ['role' => 'admin'])
            ->expectsQuestion('Nama', 'Akun Uji')
            ->expectsQuestion('Email', 'ADMIN@example.test')
            ->expectsQuestion('Kata sandi', $password)
            ->expectsQuestion('Ulangi kata sandi', $password)
            ->expectsOutput('Akun Admin berhasil dibuat.')
            ->assertSuccessful();

        $user = User::query()->where('email', 'admin@example.test')->sole();

        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_command_refuses_an_unknown_role(): void
    {
        $this->artisan('bookswapping:user-create', ['role' => 'owner'])
            ->expectsOutput('Jalankan secara interaktif dengan peran admin atau mahasiswa.')
            ->assertFailed();

        $this->assertDatabaseEmpty('users');
    }
}
