@extends('layouts.dashboard')

@section('dashboard')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn {{ $catalog ? 'btn-outline-primary' : 'btn-primary' }}" href="{{ route('books.index') }}">Lemari Buku</a>
        <a class="btn {{ $catalog ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('books.catalog') }}">Katalog Buku</a>
        @unless ($catalog)
            <a class="btn btn-primary ms-auto" href="{{ route('books.create') }}">Tambah Buku</a>
        @endunless
    </div>
    <div class="row row-cards">
        @forelse ($books as $book)
            <div class="col-sm-6 col-lg-4">
                <article class="card h-100">
                    @if ($book->foto_path)
                        <img class="card-img-top" style="aspect-ratio: 16/9; object-fit: contain;" src="{{ route('books.photo', $book) }}" alt="Foto {{ $book->judul }}">
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-2 mb-2">
                            <span class="badge bg-blue-lt">{{ ucfirst($book->tipe_penawaran) }}</span>
                            <span class="badge bg-secondary-lt">{{ ucfirst(str_replace('_', ' ', $book->status)) }}</span>
                        </div>
                        <h3 class="card-title">{{ $book->judul }}</h3>
                        @if ($book->pengarang)
                            <div class="text-secondary mb-2">{{ $book->pengarang }}</div>
                        @endif
                        @if ($book->kondisi)
                            <div>Kondisi: {{ ucfirst(str_replace('_', ' ', $book->kondisi)) }}</div>
                        @endif
                        @if ($book->deskripsi_kondisi)
                            <p class="mt-2 mb-0">{{ $book->deskripsi_kondisi }}</p>
                        @endif
                        @if ($catalog)
                            <p class="text-secondary mt-2 mb-0">Pemilik: {{ $book->owner->name }}</p>
                        @endif
                    </div>
                    @if ($catalog && $book->tipe_penawaran === 'hibah')
                        <div class="card-footer">
                            <form method="post" action="{{ route('donations.store', $book) }}">
                                @csrf
                                <button class="btn btn-primary" type="submit">Ajukan hibah</button>
                            </form>
                        </div>
                    @elseif ($catalog && $book->tipe_penawaran === 'barter')
                        <div class="card-footer">
                            <a class="btn btn-primary" href="{{ route('barters.create', $book) }}">Ajukan barter</a>
                        </div>
                    @elseif (! $catalog && $book->status === 'tersedia')
                        <div class="card-footer d-flex gap-2">
                            <a class="btn btn-outline-primary" href="{{ route('books.edit', $book) }}">Edit</a>
                            <form method="post" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini dari daftar?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    @endif
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="empty"><p class="empty-title">{{ $catalog ? 'Belum ada buku tersedia' : 'Belum ada buku di lemari' }}</p></div>
            </div>
        @endforelse
    </div>
    @if ($books->hasPages())
        <div class="mt-3">{{ $books->links('pagination::simple-bootstrap-5') }}</div>
    @endif
@endsection
