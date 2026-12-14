<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_accept_only_one_donation_per_book(): void
    {
        $owner = User::factory()->create();
        $first = User::factory()->create();
        $second = User::factory()->create();
        $book = $this->createBook($owner);

        $this->actingAs($first)->get(route('donations.index'))->assertOk()->assertSee($book->judul);
        $this->post(route('donations.store', $book))->assertRedirectToRoute('donations.index');
        $this->post(route('donations.store', $book))->assertSessionHasErrors('donation');
        $this->actingAs($second)->post(route('donations.store', $book))->assertRedirectToRoute('donations.index');

        $firstDonation = Transaction::query()->where('pemohon_id', $first->id)->sole();
        $secondDonation = Transaction::query()->where('pemohon_id', $second->id)->sole();

        $this->actingAs($owner)->get(route('donations.index'))->assertOk()->assertSee($first->name);
        $this->patch(route('donations.update', $firstDonation), ['decision' => 'accept'])->assertRedirectToRoute('donations.index');
        $this->patch(route('donations.update', $secondDonation), ['decision' => 'accept'])->assertSessionHasErrors('donation');

        $this->assertSame('disetujui', $firstDonation->refresh()->status);
        $this->assertSame('ditolak', $secondDonation->refresh()->status);
        $this->assertSame('dalam_proses', $book->refresh()->status);
    }

    public function test_only_the_owner_can_decide_and_rejection_leaves_book_available(): void
    {
        $owner = User::factory()->create();
        $student = User::factory()->create();
        $book = $this->createBook($owner);

        $this->actingAs($owner)->post(route('donations.store', $book))->assertForbidden();
        $this->actingAs($student)->post(route('donations.store', $book))->assertRedirectToRoute('donations.index');
        $donation = Transaction::query()->sole();

        $this->patch(route('donations.update', $donation), ['decision' => 'accept'])->assertForbidden();
        $this->actingAs($owner)->patch(route('donations.update', $donation), ['decision' => 'reject'])->assertRedirectToRoute('donations.index');
        $this->assertSame('ditolak', $donation->refresh()->status);
        $this->assertSame('tersedia', $book->refresh()->status);
    }

    public function test_admin_and_guest_cannot_access_student_donations(): void
    {
        $this->get(route('donations.index'))->assertRedirectToRoute('login');
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin)->get(route('donations.index'))->assertForbidden();
    }

    public function test_another_student_can_request_a_book_after_the_owner_rejects_an_application(): void
    {
        $owner = User::factory()->create();
        $first = User::factory()->create();
        $second = User::factory()->create();
        $book = $this->createBook($owner);

        $this->actingAs($first)->post(route('donations.store', $book))
            ->assertRedirectToRoute('donations.index');
        $donation = Transaction::query()->sole();
        $this->actingAs($owner)->patch(route('donations.update', $donation), ['decision' => 'reject'])
            ->assertRedirectToRoute('donations.index');

        $this->actingAs($second)->post(route('donations.store', $book))
            ->assertRedirectToRoute('donations.index')->assertSessionHasNoErrors();

        $this->assertDatabaseHas('transactions', [
            'book_id' => $book->id,
            'pemohon_id' => $second->id,
            'status' => 'menunggu',
        ]);
    }

    #[DataProvider('ineligibleBooks')]
    public function test_books_ineligible_for_donation_are_hidden_and_cannot_be_requested(array $attributes): void
    {
        $owner = User::factory()->create();
        $student = User::factory()->create();
        $book = $this->createBook($owner);
        $book->forceFill($attributes)->save();

        $this->actingAs($student)->get(route('donations.index'))->assertOk()->assertDontSee($book->judul);
        $this->post(route('donations.store', $book))->assertSessionHasErrors('donation');
        $this->assertDatabaseMissing('transactions', ['book_id' => $book->id]);
    }

    /** @return array<string, array{array<string, bool|string>}> */
    public static function ineligibleBooks(): array
    {
        return [
            'in progress' => [['status' => 'dalam_proses']],
            'hidden' => [['disembunyikan' => true]],
            'barter' => [['tipe_penawaran' => 'barter']],
        ];
    }

    public function test_invalid_decision_leaves_the_donation_pending(): void
    {
        $owner = User::factory()->create();
        $student = User::factory()->create();
        $book = $this->createBook($owner);

        $this->actingAs($student)->post(route('donations.store', $book))
            ->assertRedirectToRoute('donations.index');
        $donation = Transaction::query()->sole();
        $this->actingAs($owner)->patch(route('donations.update', $donation), ['decision' => 'invalid'])
            ->assertSessionHasErrors('decision');

        $this->assertSame('menunggu', $donation->refresh()->status);
        $this->assertSame('tersedia', $book->refresh()->status);
    }

    private function createBook(User $owner): Book
    {
        return Book::create(['user_id' => $owner->id, 'judul' => 'Dasar Pemrograman', 'tipe_penawaran' => 'hibah']);
    }
}
