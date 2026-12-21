<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\KtmVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class KtmVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_submits_ktm_and_admin_can_approve_it(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($student)->get(route('student.verification.index'))->assertOk();
        $this->submit('20260001')->assertRedirectToRoute('student.verification.index');
        $verification = KtmVerification::query()->sole();
        Storage::disk('local')->assertExists($verification->foto_path);
        $this->get(route('verification.photo', $verification))->assertOk();
        $this->submit('20260002')->assertSessionHasErrors('nim');

        $this->actingAs($admin)->get(route('admin.verification.index'))->assertOk()->assertSee($student->name);
        $this->get(route('verification.photo', $verification))->assertOk();
        $this->patch(route('admin.verification.update', $verification), ['decision' => 'accept'])
            ->assertRedirectToRoute('admin.verification.index');
        $this->assertSame('20260001', $student->refresh()->nim);
        $this->assertSame('disetujui', $verification->refresh()->status);
        $this->assertSame($admin->id, $verification->diperiksa_oleh);
        $this->patch(route('admin.verification.update', $verification), ['decision' => 'reject', 'reason' => 'Ulang'])
            ->assertSessionHasErrors('decision');
        $this->actingAs($student)->get(route('student.profile.edit'))->assertOk()->assertSee('Disetujui');
        $this->submit('20260003')->assertSessionHasErrors('nim');
    }

    public function test_rejection_requires_reason_and_student_can_resubmit(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($student);
        $this->submit('20260001')->assertRedirectToRoute('student.verification.index');
        $verification = KtmVerification::query()->sole();
        $oldPhoto = $verification->foto_path;

        $this->actingAs($admin)->patch(route('admin.verification.update', $verification), ['decision' => 'reject'])
            ->assertSessionHasErrors('reason');
        $this->patch(route('admin.verification.update', $verification), ['decision' => 'reject', 'reason' => 'Foto kurang jelas'])
            ->assertRedirectToRoute('admin.verification.index');
        $this->actingAs($student)->get(route('student.verification.index'))->assertSee('Foto kurang jelas');
        $this->submit('20260002')->assertRedirectToRoute('student.verification.index');
        $this->assertSame('menunggu', $verification->refresh()->status);
        $this->assertNull($verification->alasan_penolakan);
        $this->assertNull($student->refresh()->nim);
        Storage::disk('local')->assertMissing($oldPhoto);
        Storage::disk('local')->assertExists($verification->foto_path);
    }

    public function test_only_one_account_can_be_approved_for_the_same_nim(): void
    {
        Storage::fake('local');
        $first = User::factory()->create();
        $second = User::factory()->create();
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($first);
        $this->submit('20260001');
        $this->actingAs($second);
        $this->submit('20260001');
        $firstVerification = KtmVerification::query()->where('user_id', $first->id)->sole();
        $secondVerification = KtmVerification::query()->where('user_id', $second->id)->sole();

        $this->actingAs($admin)->patch(route('admin.verification.update', $firstVerification), ['decision' => 'accept'])
            ->assertRedirectToRoute('admin.verification.index');
        $this->patch(route('admin.verification.update', $secondVerification), ['decision' => 'accept'])
            ->assertSessionHasErrors('decision');
        $this->assertNull($second->refresh()->nim);
        $this->assertSame('menunggu', $secondVerification->refresh()->status);
    }

    public function test_roles_photo_privacy_and_validation(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->get(route('student.verification.index'))->assertRedirectToRoute('login');
        $this->actingAs($student);
        $this->post(route('student.verification.store'), [
            'nim' => 'invalid', 'foto' => UploadedFile::fake()->create('notes.txt', 20, 'text/plain'),
        ])->assertSessionHasErrors(['nim', 'foto']);
        $this->submit('20260001');
        $verification = KtmVerification::query()->sole();

        $this->actingAs($other)->get(route('verification.photo', $verification))->assertForbidden();
        $this->get(route('admin.verification.index'))->assertForbidden();
        $this->patch(route('admin.verification.update', $verification), ['decision' => 'accept'])->assertForbidden();
        $this->actingAs($admin)->get(route('student.verification.index'))->assertForbidden();
    }

    private function submit(string $nim): TestResponse
    {
        return $this->post(route('student.verification.store'), [
            'nim' => $nim,
            'foto' => UploadedFile::fake()->image('ktm.jpg'),
        ]);
    }
}
