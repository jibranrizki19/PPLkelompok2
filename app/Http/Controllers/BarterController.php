<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BarterController extends Controller
{
    public function index(Request $request): View
    {
        $studentId = $request->user()->id;

        return view('barters.index', $this->layout('Transaksi Barter') + [
            'barters' => Transaction::query()->with(['book', 'offeredBook', 'applicant'])
                ->where('jenis', 'barter')
                ->where(fn ($query) => $query->where('pemohon_id', $studentId)->orWhere('pemilik_id', $studentId))
                ->latest('id')->simplePaginate(10),
        ]);
    }

    public function create(Request $request, Book $book): View
    {
        abort_if($book->user_id === $request->user()->id, 403);
        abort_unless($this->isAvailable($book), 404);

        return view('barters.create', $this->layout('Ajukan Barter') + [
            'book' => $book,
            'offeredBooks' => Book::query()->where('user_id', $request->user()->id)
                ->where('tipe_penawaran', 'barter')->where('status', 'tersedia')
                ->where('disembunyikan', false)->orderBy('judul')->get(),
        ]);
    }

    public function store(Request $request, Book $book): RedirectResponse
    {
        $studentId = $request->user()->id;
        abort_if($book->user_id === $studentId, 403);
        $offeredId = (int) $request->validate([
            'book_tukar_id' => ['required', 'integer', 'exists:books,id'],
        ])['book_tukar_id'];

        DB::transaction(function () use ($book, $offeredId, $studentId): void {
            $books = Book::query()->whereKey([$book->id, $offeredId])
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $target = $books->get($book->id);
            $offered = $books->get($offeredId);
            abort_unless($target && $offered, 404);
            abort_if($target->user_id === $studentId || $offered->user_id !== $studentId, 403);
            $this->ensureAvailable($target, $offered);

            $barter = Transaction::firstOrCreate(
                ['book_id' => $target->id, 'pemohon_id' => $studentId, 'jenis' => 'barter'],
                ['pemilik_id' => $target->user_id, 'book_tukar_id' => $offered->id],
            );

            if (! $barter->wasRecentlyCreated) {
                throw ValidationException::withMessages(['barter' => 'Kamu sudah mengajukan barter untuk buku ini.']);
            }
        }, 3);

        return redirect()->route('barters.index')->with('status', 'Pengajuan barter dikirim.');
    }

    public function update(Request $request, Transaction $barter): RedirectResponse
    {
        abort_unless($barter->jenis === 'barter', 404);
        abort_unless($barter->pemilik_id === $request->user()->id, 403);
        $decision = $request->validate(['decision' => ['required', 'in:accept,reject']])['decision'];

        DB::transaction(function () use ($barter, $decision): void {
            $bookIds = [$barter->book_id, $barter->book_tukar_id];
            $books = Book::query()->whereKey($bookIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $barter = Transaction::query()->lockForUpdate()->findOrFail($barter->id);
            $target = $books->get($barter->book_id);
            $offered = $books->get($barter->book_tukar_id);
            abort_unless($target && $offered, 404);
            abort_unless($target->user_id === $barter->pemilik_id && $offered->user_id === $barter->pemohon_id, 403);

            if ($barter->status !== 'menunggu') {
                throw ValidationException::withMessages(['barter' => 'Pengajuan ini sudah diproses.']);
            }

            if ($decision === 'accept') {
                $this->ensureAvailable($target, $offered);
                foreach ($books as $book) {
                    $book->status = 'dalam_proses';
                    $book->save();
                }

                $barter->status = 'disetujui';
                $barter->disetujui_pada = now();
                Transaction::query()->where('status', 'menunggu')->whereKeyNot($barter->id)
                    ->where(fn (Builder $query) => $query->whereIn('book_id', $bookIds)->orWhereIn('book_tukar_id', $bookIds))
                    ->update(['status' => 'ditolak']);
            } else {
                $barter->status = 'ditolak';
            }

            $barter->save();
        }, 3);

        return redirect()->route('barters.index')->with('status', 'Keputusan tersimpan.');
    }

    private function isAvailable(Book $book): bool
    {
        return $book->status === 'tersedia' && $book->tipe_penawaran === 'barter' && ! $book->disembunyikan;
    }

    private function ensureAvailable(Book $target, Book $offered): void
    {
        if (! $this->isAvailable($target) || ! $this->isAvailable($offered)) {
            throw ValidationException::withMessages(['barter' => 'Kedua buku harus tersedia untuk barter.']);
        }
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
