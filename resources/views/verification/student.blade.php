@extends('layouts.dashboard')

@section('dashboard')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <div class="card col-lg-8">
        <div class="card-header"><h2 class="card-title">Status verifikasi</h2></div>
        <div class="card-body">
            <p class="mb-2"><strong>{{ $verification ? ucfirst($verification->status) : 'Belum mengajukan' }}</strong></p>
            @if ($verification)
                <p>NIM: {{ $verification->nim }}</p>
                <a href="{{ route('verification.photo', $verification) }}" target="_blank" rel="noopener">Lihat foto KTM</a>
                @if ($verification->status === 'ditolak')
                    <p class="mt-3 text-danger">Alasan penolakan: {{ $verification->alasan_penolakan }}</p>
                @endif
            @endif
        </div>
    </div>
    @if (! $verification || $verification->status === 'ditolak')
        <form class="card col-lg-8 mt-3" method="post" enctype="multipart/form-data" action="{{ route('student.verification.store') }}">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input id="nim" name="nim" class="form-control" inputmode="numeric" value="{{ old('nim', $verification?->nim) }}" required maxlength="30">
                </div>
                <div>
                    <label for="foto" class="form-label">Foto KTM</label>
                    <input id="foto" name="foto" type="file" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                    <div class="form-hint">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                </div>
            </div>
            <div class="card-footer"><button class="btn btn-primary" type="submit">Ajukan verifikasi</button></div>
        </form>
    @endif
@endsection
