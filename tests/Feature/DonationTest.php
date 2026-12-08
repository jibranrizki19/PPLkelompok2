<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    private function createBook(User $owner): Book
    {
        return Book::create(['user_id' => $owner->id, 'judul' => 'Dasar Pemrograman', 'tipe_penawaran' => 'hibah']);
    }
}
