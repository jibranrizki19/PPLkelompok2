<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_create_edit_and_remove_own_book_with_photo(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $this->actingAs($student)->get(route('books.create'))->assertOk();
        $this->post(route('books.store'), $this->details() + [
            'foto' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertRedirectToRoute('books.index');

        $book = Book::query()->sole();
        $this->assertSame($student->id, $book->user_id);
        Storage::disk('local')->assertExists($book->foto_path);
        $this->get(route('books.photo', $book))->assertOk();
        $oldPhoto = $book->foto_path;

        $this->get(route('books.edit', $book))->assertOk();
        $this->put(route('books.update', $book), array_replace($this->details(), [
            'judul' => 'Judul Baru', 'foto' => UploadedFile::fake()->image('new.png'),
        ]))->assertRedirectToRoute('books.index');

        $this->assertSame('Judul Baru', $book->refresh()->judul);
        Storage::disk('local')->assertMissing($oldPhoto);
        Storage::disk('local')->assertExists($book->foto_path);
        $this->delete(route('books.destroy', $book))->assertRedirectToRoute('books.index');
        $this->assertDatabaseHas('books', ['id' => $book->id, 'disembunyikan' => true]);
        $this->get(route('books.photo', $book))->assertNotFound();
        $this->get(route('books.index'))->assertDontSee('Judul Baru');
    }

    public function test_catalog_shows_available_books_and_allows_donation_from_real_book(): void
    {
        $owner = User::factory()->create();
        $student = User::factory()->create();
        $this->actingAs($owner)->post(route('books.store'), $this->details())->assertRedirectToRoute('books.index');
        $book = Book::query()->sole();

        $this->actingAs($student)->get(route('books.catalog'))->assertOk()->assertSee($book->judul);
        $this->get(route('donations.index'))->assertOk()->assertSee($book->judul);
        $this->post(route('donations.store', $book))->assertRedirectToRoute('donations.index');

        $this->actingAs($owner)->get(route('books.edit', $book))->assertStatus(409);
        $this->delete(route('books.destroy', $book))->assertStatus(409);
        $this->patch(route('donations.update', Transaction::query()->sole()), ['decision' => 'accept'])
            ->assertRedirectToRoute('donations.index');
        $this->actingAs($student)->get(route('books.catalog'))->assertDontSee($book->judul);
    }

    public function test_other_students_and_admin_cannot_modify_books(): void
    {
        $owner = User::factory()->create();
        $student = User::factory()->create();
        $book = Book::create(['user_id' => $owner->id] + $this->details());

        $this->actingAs($student)->get(route('books.edit', $book))->assertForbidden();
        $this->put(route('books.update', $book), $this->details())->assertForbidden();
        $this->delete(route('books.destroy', $book))->assertForbidden();

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin)->get(route('books.index'))->assertForbidden();
        $this->post(route('books.store'), $this->details())->assertForbidden();
        $this->assertDatabaseHas('books', ['id' => $book->id, 'disembunyikan' => false]);
    }

    public function test_invalid_book_details_and_non_image_are_rejected(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $this->actingAs($student)->post(route('books.store'), [
            'judul' => '', 'foto' => UploadedFile::fake()->create('notes.txt', 20, 'text/plain'),
        ])->assertSessionHasErrors(['judul', 'pengarang', 'kondisi', 'tipe_penawaran', 'foto']);
        $this->assertDatabaseCount('books', 0);
        Storage::disk('local')->assertDirectoryEmpty('book-photos');
    }

    private function details(): array
    {
        return [
            'judul' => 'Dasar Pemrograman',
            'pengarang' => 'Penulis Demo',
            'kondisi' => 'baik',
            'deskripsi_kondisi' => 'Halaman lengkap.',
            'tipe_penawaran' => 'hibah',
        ];
    }
}
