@extends('layouts.dashboard')

@section('dashboard')
    <form class="card col-lg-8" method="post" enctype="multipart/form-data"
        action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}">
        @csrf
        @if ($book->exists)
            @method('PUT')
        @endif
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif
            <div class="mb-3">
                <label for="judul" class="form-label">Judul buku</label>
                <input id="judul" name="judul" class="form-control" value="{{ old('judul', $book->judul) }}" maxlength="200" required>
            </div>
            <div class="mb-3">
                <label for="pengarang" class="form-label">Pengarang</label>
                <input id="pengarang" name="pengarang" class="form-control" value="{{ old('pengarang', $book->pengarang) }}" maxlength="150" required>
            </div>
            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label for="kondisi" class="form-label">Kondisi</label>
                    <select id="kondisi" name="kondisi" class="form-select" required>
                        <option value="">Pilih kondisi</option>
                        @foreach (['baru' => 'Baru', 'baik' => 'Baik', 'cukup' => 'Cukup', 'rusak_ringan' => 'Rusak ringan'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('kondisi', $book->kondisi) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 mb-3">
                    <label for="tipe_penawaran" class="form-label">Jenis penawaran</label>
                    <select id="tipe_penawaran" name="tipe_penawaran" class="form-select" required>
                        @foreach (['hibah' => 'Hibah', 'barter' => 'Barter'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('tipe_penawaran', $book->tipe_penawaran) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="deskripsi_kondisi" class="form-label">Deskripsi kondisi</label>
                <textarea id="deskripsi_kondisi" name="deskripsi_kondisi" class="form-control" rows="4" maxlength="2000" required>{{ old('deskripsi_kondisi', $book->deskripsi_kondisi) }}</textarea>
            </div>
            <div>
                <label for="foto" class="form-label">Foto buku</label>
                <input id="foto" name="foto" type="file" class="form-control" accept="image/jpeg,image/png,image/webp">
                <div class="form-hint">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                @if ($book->foto_path)
                    <img class="mt-2 rounded" style="max-width: 160px;" src="{{ route('books.photo', $book) }}" alt="Foto buku saat ini">
                @endif
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="{{ route('books.index') }}">Batal</a>
        </div>
    </form>
@endsection
