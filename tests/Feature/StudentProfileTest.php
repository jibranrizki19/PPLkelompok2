<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_change_name_without_changing_account_access(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)->get(route('student.profile.edit'))->assertOk()->assertSee($student->email);

        $this->patch(route('student.profile.update'), [
            'name' => 'Nama Baru', 'email' => $student->email, 'role' => UserRole::Admin->value,
        ])->assertRedirectToRoute('student.profile.edit');

        $this->assertSame('Nama Baru', $student->refresh()->name);
        $this->assertSame(UserRole::Student, $student->role);
        $this->assertNotNull($student->email_verified_at);
    }

    public function test_changing_email_requires_current_password_and_clears_verification(): void
    {
        $student = User::factory()->create();
        $newProfile = ['name' => $student->name, 'email' => 'baru@example.test'];

        $this->actingAs($student)->patch(route('student.profile.update'), $newProfile)
            ->assertSessionHasErrors('password');
        $this->patch(route('student.profile.update'), $newProfile + ['password' => 'incorrect'])
            ->assertSessionHasErrors('password');
        $this->patch(route('student.profile.update'), $newProfile + ['password' => 'password'])
            ->assertRedirectToRoute('student.profile.edit');

        $this->assertSame($newProfile['email'], $student->refresh()->email);
        $this->assertNull($student->email_verified_at);
    }

    public function test_duplicate_email_and_missing_name_are_rejected(): void
    {
        $other = User::factory()->create();
        $student = User::factory()->create();
        $this->actingAs($student)->patch(route('student.profile.update'), [
            'name' => '', 'email' => strtoupper($other->email), 'password' => 'password',
        ])->assertSessionHasErrors(['name', 'email']);

        $this->assertNotSame($other->email, $student->refresh()->email);
    }

    public function test_profile_requires_student_access(): void
    {
        $this->get(route('student.profile.edit'))->assertRedirectToRoute('login');
        $this->patch(route('student.profile.update'))->assertRedirectToRoute('login');

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin)->get(route('student.profile.edit'))->assertForbidden();
        $this->patch(route('student.profile.update'))->assertForbidden();
    }
}
