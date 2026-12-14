<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    public function test_guests_are_sent_to_login_from_both_dashboards(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    }

    #[DataProvider('dashboards')]
    public function test_dashboards_enforce_roles_and_show_the_correct_workspace(
        UserRole $role,
        string $allowed,
        string $forbidden,
        string $heading,
    ): void {
        $this->withoutVite();
        $user = User::factory()->make(['role' => $role, 'name' => 'Tes <Akun>']);

        $this->actingAs($user)->get(route($allowed))
            ->assertOk()
            ->assertSee($heading)
            ->assertSee('navbar-vertical', false)
            ->assertSee('data-bs-theme="dark"', false)
            ->assertSee($role === UserRole::Admin ? 'Verifikasi KTM' : 'Transaksi')
            ->assertDontSee($role === UserRole::Admin ? 'Lemari Buku' : 'Verifikasi KTM')
            ->assertSee('Tes <Akun>')
            ->assertDontSee('Tes <Akun>', false);

        $this->get(route($forbidden))->assertForbidden();
        $this->get(route('dashboard'))->assertRedirect(route($allowed));
    }

    /** @return array<string, array{UserRole, string, string, string}> */
    public static function dashboards(): array
    {
        return [
            'admin' => [UserRole::Admin, 'admin.dashboard', 'student.dashboard', 'Ringkasan pengelolaan'],
            'student' => [UserRole::Student, 'student.dashboard', 'admin.dashboard', 'Ruang buku kampus'],
        ];
    }
}
