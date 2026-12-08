<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentRegistrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_can_register_only_as_a_student_and_then_sign_in(): void
    {
        $this->withoutVite();
        $this->get(route('register'))->assertOk()->assertSee('Daftar sebagai mahasiswa');

        $this->post(route('register.store'), [
            'name' => 'Mahasiswa Uji',
            'email' => ' STUDENT@example.test ',
            'password' => 'example-password',
            'password_confirmation' => 'example-password',
            'role' => UserRole::Admin->value,
        ])->assertRedirect(route('login'));

        $this->assertGuest();
        $user = User::where('email', 'student@example.test')->sole();
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertNull($user->email_verified_at);
        $this->assertTrue(Hash::check('example-password', $user->password));

        $this->post(route('login.store'), [
            'email' => 'student@example.test',
            'password' => 'example-password',
        ])->assertRedirect(route('student.dashboard'));
    }

    public function test_duplicate_email_and_mismatched_password_are_rejected(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Mahasiswa Uji',
            'email' => 'EXISTING@example.test',
            'password' => 'example-password',
            'password_confirmation' => 'another-password',
        ])->assertRedirect(route('register'))->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }
}
