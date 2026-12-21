<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarterTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_connects_to_barter_and_acceptance_reserves_both_books(): void
    {
        $owner = User::factory()->create();
        $student = User::factory()->create();
        $third = User::factory()->create();
        $target = $this->createBook($owner, 'Algoritma');
        $offered = $this->createBook($student, 'Basis Data');
        $other = $this->createBook($third, 'Jaringan');
        $donation = $this->createBook($student, 'Buku Hibah', 'hibah');

        $this->actingAs($student)->get(route('books.catalog'))->assertOk()->assertSee(route('barters.create', $target));
        $this->get(route('barters.create', $target))->assertOk()->assertSee($offered->judul)->assertDontSee($donation->judul);
        $this->post(route('barters.store', $target), ['book_tukar_id' => $offered->id])->assertRedirectToRoute('barters.index');
        $barter = Transaction::query()->sole();
        $this->post(route('barters.store', $target), ['book_tukar_id' => $offered->id])->assertSessionHasErrors('barter');
        $this->delete(route('books.destroy', $offered))->assertStatus(409);

        $this->actingAs($third)->post(route('barters.store', $offered), ['book_tukar_id' => $other->id])->assertRedirectToRoute('barters.index');
        $competing = Transaction::query()->where('pemohon_id', $third->id)->sole();

        $this->actingAs($owner)->get(route('barters.index'))->assertOk()
            ->assertSee($student->name)->assertSee($offered->judul);
        $this->patch(route('barters.update', $barter), ['decision' => 'accept'])->assertRedirectToRoute('barters.index');

        $this->assertSame('disetujui', $barter->refresh()->status);
        $this->assertNotNull($barter->disetujui_pada);
        $this->assertSame('ditolak', $competing->refresh()->status);
        $this->assertSame('dalam_proses', $target->refresh()->status);
        $this->assertSame('dalam_proses', $offered->refresh()->status);
        $this->assertSame('tersedia', $other->refresh()->status);
        $this->actingAs($third)->get(route('books.catalog'))->assertOk()->assertDontSee($target->judul)->assertDontSee($offered->judul);
    }

    public function test_only_the_owner_can_decide_and_rejection_leaves_both_books_available(): void
    {
        $owner = User::factory()->create();
        $student = User::factory()->create();
        $target = $this->createBook($owner, 'Algoritma');
        $offered = $this->createBook($student, 'Basis Data');

        $this->actingAs($student)->post(route('barters.store', $target), ['book_tukar_id' => $offered->id])->assertRedirectToRoute('barters.index');
        $barter = Transaction::query()->sole();
        $this->patch(route('barters.update', $barter), ['decision' => 'accept'])->assertForbidden();
        $this->actingAs($owner)->patch(route('barters.update', $barter), ['decision' => 'reject'])->assertRedirectToRoute('barters.index');

        $this->assertSame('ditolak', $barter->refresh()->status);
        $this->assertSame('tersedia', $target->refresh()->status);
        $this->assertSame('tersedia', $offered->refresh()->status);
        $this->actingAs($student)->get(route('books.edit', $offered))->assertOk();
    }

    public function test_barter_rejects_invalid_books_and_unauthorized_users(): void
    {
        $owner = User::factory()->create();
        $student = User::factory()->create();
        $target = $this->createBook($owner, 'Algoritma');
        $offered = $this->createBook($student, 'Basis Data');
        $donation = $this->createBook($student, 'Hibah', 'hibah');

        $this->get(route('barters.index'))->assertRedirectToRoute('login');
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]))->get(route('barters.index'))->assertForbidden();
        $this->actingAs($student)->post(route('barters.store', $offered), ['book_tukar_id' => $offered->id])->assertForbidden();
        $this->post(route('barters.store', $target), ['book_tukar_id' => $target->id])->assertForbidden();
        $this->post(route('barters.store', $target), ['book_tukar_id' => $donation->id])->assertSessionHasErrors('barter');
        $offered->forceFill(['disembunyikan' => true])->save();
        $this->post(route('barters.store', $target), ['book_tukar_id' => $offered->id])->assertSessionHasErrors('barter');

        $this->assertDatabaseCount('transactions', 0);
    }

    private function createBook(User $owner, string $title, string $type = 'barter'): Book
    {
        return Book::create(['user_id' => $owner->id, 'judul' => $title, 'tipe_penawaran' => $type]);
    }
}
