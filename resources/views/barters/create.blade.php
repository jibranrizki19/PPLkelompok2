@extends('layouts.dashboard')

@section('dashboard')
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <div class="card">
        <div class="card-header"><h2 class="card-title">Buku yang ingin ditukar</h2></div>
        <div class="card-body">
            <h3>{{ $book->judul }}</h3>
            <p class="text-secondary">Pemilik: {{ $book->owner->name }}</p>
            @if ($offeredBooks->isNotEmpty())
                <form method="post" action="{{ route('barters.store', $book) }}">
                    @csrf
                    <label for="book_tukar_id" class="form-label required">Pilih buku dari lemari sendiri</label>
                    <select name="book_tukar_id" id="book_tukar_id" class="form-select mb-3" required>
                        <option value="">Pilih buku</option>
                        @foreach ($offeredBooks as $offered)
                            <option value="{{ $offered->id }}" @selected(old('book_tukar_id') == $offered->id)>{{ $offered->judul }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary" type="submit">Kirim pengajuan</button>
                    <a class="btn btn-outline-secondary" href="{{ route('books.catalog') }}">Kembali</a>
                </form>
            @else
                <p>Belum ada buku milik sendiri yang tersedia untuk barter.</p>
                <a class="btn btn-primary" href="{{ route('books.create') }}">Tambah buku</a>
                <a class="btn btn-outline-secondary" href="{{ route('books.catalog') }}">Kembali</a>
            @endif
        </div>
    </div>
@endsection
