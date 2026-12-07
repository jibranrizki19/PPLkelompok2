<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthenticatedSessionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_open_the_login_form(): void
    {
        $this->withoutVite();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk')
            ->assertSee('name="_token"', false);
    }

    #[DataProvider('roles')]
    public function test_valid_credentials_open_the_correct_dashboard(UserRole $role, string $destination): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->post(route('login.store'), [
            'email' => strtoupper($user->email),
            'password' => 'password',
            'role' => UserRole::Admin->value,
        ])->assertRedirect(route($destination));

        $this->assertAuthenticatedAs($user);
        $this->assertSame($role, $user->fresh()->role);
    }

    /** @return array<string, array{UserRole, string}> */
    public static function roles(): array
    {
        return [
            'administrator' => [UserRole::Admin, 'admin.dashboard'],
            'student' => [UserRole::Student, 'student.dashboard'],
        ];
    }

    public function test_invalid_credentials_return_a_generic_error(): void
    {
        $user = User::factory()->create();

        $this->fromRoute('login')->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'sandi-salah',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

        $this->assertGuest();
    }

    public function test_invalid_form_fields_are_rejected(): void
    {
        $this->fromRoute('login')->post(route('login.store'), [
            'email' => 'bukan-email',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Masukkan alamat email yang valid.',
                'password' => 'Masukkan kata sandi.',
            ]);

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $user = User::factory()->create();
        $this->freezeTime();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'sandi-salah',
            ])->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        }

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors([
            'email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam 60 detik.',
        ]);

        $this->assertGuest();

        $this->travel(61)->seconds();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_ends_the_session_and_protects_the_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->withSession(['example' => 'session data'])
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionMissing('example');

        $this->assertGuest();
        $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    }
}
