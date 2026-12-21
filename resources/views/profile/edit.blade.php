@extends('layouts.dashboard')

@section('dashboard')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <div class="card col-lg-7 mb-3">
        <div class="card-body d-flex justify-content-between align-items-center gap-2">
            <div>
                <h3 class="card-title mb-1">Verifikasi KTM</h3>
                <span class="text-secondary">{{ $verification ? ucfirst($verification->status) : 'Belum mengajukan' }}</span>
            </div>
            <a class="btn btn-outline-primary" href="{{ route('student.verification.index') }}">Lihat verifikasi</a>
        </div>
    </div>
    <form class="card col-lg-7" method="post" action="{{ route('student.profile.update') }}">
        @csrf
        @method('PATCH')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="name">Nama</label>
                <input @class(['form-control', 'is-invalid' => $errors->has('name')])
                    id="name" name="name" value="{{ old('name', $student->name) }}"
                    autocomplete="name" maxlength="255" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input @class(['form-control', 'is-invalid' => $errors->has('email')])
                    id="email" name="email" type="email" value="{{ old('email', $student->email) }}"
                    autocomplete="email" maxlength="254" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="form-label" for="password">Kata sandi saat ini</label>
                <input @class(['form-control', 'is-invalid' => $errors->has('password')])
                    id="password" name="password" type="password" autocomplete="current-password"
                    aria-describedby="profile-password-help">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div id="profile-password-help" class="form-hint">Wajib diisi saat mengubah email.</div>
            </div>
        </div>
        <div class="card-footer">
            <button class="btn btn-primary" type="submit">Simpan perubahan</button>
        </div>
    </form>
@endsection
