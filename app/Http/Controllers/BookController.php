<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\SaveBookRequest;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        return view('books.index', $this->layout('Lemari Buku') + [
            'catalog' => false,
            'books' => Book::query()->where('user_id', $request->user()->id)
                ->where('disembunyikan', false)->latest('id')->simplePaginate(12),
        ]);
    }

    public function catalog(Request $request): View
    {
        return view('books.index', $this->layout('Katalog Buku') + [
            'catalog' => true,
            'books' => Book::query()->with('owner')
                ->where('user_id', '!=', $request->user()->id)
                ->where('disembunyikan', false)->where('status', 'tersedia')
                ->latest('id')->simplePaginate(12),
        ]);
    }

    public function create(): View
    {
        return view('books.form', $this->layout('Tambah Buku') + ['book' => new Book]);
    }

    public function store(SaveBookRequest $request): RedirectResponse
    {
        $book = new Book(['user_id' => $request->user()->id]);
        $this->saveBook($request, $book);

        return redirect()->route('books.index')->with('status', 'Buku berhasil ditambahkan.');
    }

    public function edit(Request $request, Book $book): View
    {
        $this->ensureEditable($book, $request->user()->id);

        return view('books.form', $this->layout('Edit Buku') + ['book' => $book]);
    }

    public function update(SaveBookRequest $request, Book $book): RedirectResponse
    {
        $this->saveBook($request, $book);

        return redirect()->route('books.index')->with('status', 'Buku berhasil diperbarui.');
    }

    public function destroy(Request $request, Book $book): RedirectResponse
    {
        DB::transaction(function () use ($request, $book): void {
            $book = Book::query()->lockForUpdate()->findOrFail($book->id);
            $this->ensureEditable($book, $request->user()->id);
            $book->disembunyikan = true;
            $book->save();
        }, 3);

        return redirect()->route('books.index')->with('status', 'Buku berhasil dihapus dari daftar.');
    }

    public function photo(Book $book): StreamedResponse
    {
        abort_if($book->disembunyikan || ! $book->foto_path, 404);
        abort_unless(Storage::disk('local')->exists($book->foto_path), 404);

        return Storage::disk('local')->response($book->foto_path);
    }

    private function saveBook(SaveBookRequest $request, Book $book): void
    {
        $newPhoto = null;
        $oldPhoto = null;

        try {
            if ($request->hasFile('foto')) {
                $newPhoto = $request->file('foto')->store('book-photos', 'local');
                if ($newPhoto === false) {
                    throw ValidationException::withMessages(['foto' => 'Foto gagal disimpan.']);
                }
            }

            DB::transaction(function () use ($request, $book, $newPhoto, &$oldPhoto): void {
                if ($book->exists) {
                    $book = Book::query()->lockForUpdate()->findOrFail($book->id);
                    $this->ensureEditable($book, $request->user()->id);
                }

                $book->fill($request->safe()->except(['foto']));
                if ($newPhoto !== null) {
                    $oldPhoto = $book->foto_path;
                    $book->foto_path = $newPhoto;
                }
                $book->save();
            });
        } catch (Throwable $exception) {
            if ($newPhoto) {
                Storage::disk('local')->delete($newPhoto);
            }

            throw $exception;
        }

        if ($oldPhoto) {
            Storage::disk('local')->delete($oldPhoto);
        }
    }

    private function ensureEditable(Book $book, int $studentId): void
    {
        abort_unless($book->user_id === $studentId, 403);
        abort_if($book->disembunyikan, 404);
        abort_if($book->status !== 'tersedia' || Transaction::query()
            ->where(fn ($query) => $query->where('book_id', $book->id)->orWhere('book_tukar_id', $book->id))
            ->whereIn('status', ['menunggu', 'disetujui'])->exists(),
            409, 'Buku sedang memiliki pengajuan aktif.');
    }

    private function layout(string $heading): array
    {
        return [
            'dashboardRoute' => 'student.dashboard',
            'heading' => $heading,
            'roleLabel' => UserRole::Student->label(),
        ];
    }
}
