@extends('layouts.dashboard')

@section('dashboard')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-outline-primary" href="{{ route('donations.index') }}">Hibah</a>
        <a class="btn btn-primary" href="{{ route('barters.index') }}">Barter</a>
        <a class="btn btn-outline-primary ms-auto" href="{{ route('books.catalog') }}">Katalog Buku</a>
    </div>
    <section class="card">
        <div class="card-header"><h2 class="card-title">Pengajuan barter masuk dan keluar</h2></div>
        <div class="list-group list-group-flush">
            @forelse ($barters as $barter)
                <div class="list-group-item d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <strong>{{ $barter->book->judul }} ↔ {{ $barter->offeredBook?->judul ?? 'Buku penukar tidak tersedia' }}</strong>
                        <div class="text-secondary">
                            {{ $barter->pemilik_id === auth()->id() ? 'Dari '.$barter->applicant->name : 'Pengajuan kamu' }}
                        </div>
                        <div class="text-secondary">Status: {{ ucfirst($barter->status) }}</div>
                    </div>
                    @if ($barter->pemilik_id === auth()->id() && $barter->status === 'menunggu')
                        <form class="d-flex gap-2" method="post" action="{{ route('barters.update', $barter) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-primary" name="decision" value="accept">Terima</button>
                            <button class="btn btn-outline-danger" name="decision" value="reject">Tolak</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="list-group-item text-secondary mb-0">Belum ada pengajuan barter.</p>
            @endforelse
        </div>
        @if ($barters->hasPages())
            <div class="card-footer">{{ $barters->links('pagination::simple-bootstrap-5') }}</div>
        @endif
    </section>
@endsection
