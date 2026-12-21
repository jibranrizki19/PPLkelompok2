@extends('layouts.dashboard')

@section('dashboard')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-primary" href="{{ route('donations.index') }}">Hibah</a>
        <a class="btn btn-outline-primary" href="{{ route('barters.index') }}">Barter</a>
    </div>

    <section class="card mb-3">
        <div class="card-header"><h2 class="card-title">Buku tersedia untuk hibah</h2></div>
        <div class="list-group list-group-flush">
            @forelse ($books as $book)
                <div class="list-group-item d-flex align-items-center justify-content-between gap-3">
                    <span>{{ $book->judul }}</span>
                    <form method="post" action="{{ route('donations.store', $book) }}">
                        @csrf
                        <button class="btn btn-primary" type="submit">Ajukan hibah</button>
                    </form>
                </div>
            @empty
                <p class="list-group-item text-secondary mb-0">Belum ada buku yang bisa diajukan.</p>
            @endforelse
        </div>
        @if ($books->hasPages())
            <div class="card-footer">{{ $books->withQueryString()->links('pagination::simple-bootstrap-5') }}</div>
        @endif
    </section>

    <section class="card">
        <div class="card-header"><h2 class="card-title">Pengajuan masuk dan keluar</h2></div>
        <div class="list-group list-group-flush">
            @forelse ($donations as $donation)
                <div class="list-group-item d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <strong>{{ $donation->book->judul }}</strong>
                        <div class="text-secondary">
                            {{ $donation->pemilik_id === auth()->id() ? 'Dari '.$donation->applicant->name : 'Pengajuan kamu' }}
                            · {{ ucfirst($donation->status) }}
                        </div>
                    </div>
                    @if ($donation->pemilik_id === auth()->id() && $donation->status === 'menunggu')
                        <form class="d-flex gap-2" method="post" action="{{ route('donations.update', $donation) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-primary" name="decision" value="accept">Terima</button>
                            <button class="btn btn-outline-danger" name="decision" value="reject">Tolak</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="list-group-item text-secondary mb-0">Belum ada pengajuan.</p>
            @endforelse
        </div>
        @if ($donations->hasPages())
            <div class="card-footer">{{ $donations->withQueryString()->links('pagination::simple-bootstrap-5') }}</div>
        @endif
    </section>
@endsection
