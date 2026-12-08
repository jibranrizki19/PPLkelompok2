<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $studentId = $request->user()->id;

        return view('donations.index', [
            'dashboardRoute' => 'student.dashboard',
            'heading' => 'Transaksi Hibah',
            'roleLabel' => UserRole::Student->label(),
            'books' => Book::query()->where('user_id', '!=', $studentId)
                ->where('tipe_penawaran', 'hibah')->where('status', 'tersedia')
                ->where('disembunyikan', false)->orderByDesc('id')->simplePaginate(10, ['*'], 'books'),
            'donations' => Transaction::query()->with(['book', 'applicant'])
                ->where('jenis', 'hibah')
                ->where(fn ($query) => $query->where('pemohon_id', $studentId)->orWhere('pemilik_id', $studentId))
                ->orderByDesc('id')->simplePaginate(10),
        ]);
    }

    public function store(Request $request, Book $book): RedirectResponse
    {
        $studentId = $request->user()->id;

        DB::transaction(function () use ($book, $studentId): void {
            $book = Book::query()->lockForUpdate()->findOrFail($book->id);
            abort_if($book->user_id === $studentId, 403);
            $this->ensureAvailable($book);

            $donation = Transaction::firstOrCreate(
                ['book_id' => $book->id, 'pemohon_id' => $studentId, 'jenis' => 'hibah'],
                ['pemilik_id' => $book->user_id],
            );
            if (! $donation->wasRecentlyCreated) {
                throw ValidationException::withMessages(['donation' => 'Kamu sudah mengajukan buku ini.']);
            }
        }, 3);

        return redirect()->route('donations.index')->with('status', 'Pengajuan hibah dikirim.');
    }

    public function update(Request $request, Transaction $donation): RedirectResponse
    {
        abort_unless($donation->jenis === 'hibah', 404);
        abort_unless($donation->pemilik_id === $request->user()->id, 403);
        $decision = $request->validate(['decision' => ['required', 'in:accept,reject']])['decision'];

        DB::transaction(function () use ($donation, $decision): void {
            $book = Book::query()->lockForUpdate()->findOrFail($donation->book_id);
            $donation = Transaction::query()->lockForUpdate()->findOrFail($donation->id);
            abort_unless($book->user_id === $donation->pemilik_id, 403);

            if ($donation->status !== 'menunggu') {
                throw ValidationException::withMessages(['donation' => 'Pengajuan ini sudah diproses.']);
            }

            if ($decision === 'accept') {
                $this->ensureAvailable($book);
                $book->status = 'dalam_proses';
                $book->save();
                $donation->status = 'disetujui';
                $donation->disetujui_pada = now();
                Transaction::query()->where('book_id', $book->id)->where('jenis', 'hibah')
                    ->where('status', 'menunggu')->whereKeyNot($donation->id)->update(['status' => 'ditolak']);
            } else {
                $donation->status = 'ditolak';
            }

            $donation->save();
        }, 3);

        return redirect()->route('donations.index')->with('status', 'Keputusan tersimpan.');
    }

    private function ensureAvailable(Book $book): void
    {
        if ($book->status !== 'tersedia' || $book->tipe_penawaran !== 'hibah' || $book->disembunyikan) {
            throw ValidationException::withMessages(['donation' => 'Buku ini sudah tidak tersedia untuk hibah.']);
        }
    }
}
