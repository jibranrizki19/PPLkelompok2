@extends('layouts.base')

@section('title', 'Daftar')
@section('body-class', 'd-flex flex-column')

@section('body')
    <main class="page page-center" id="main-content" tabindex="-1">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <span class="navbar-brand">BookSwapping</span>
            </div>
            <div class="card card-md">
                <div class="card-body">
                    <h1 class="h2 text-center mb-4">Daftar sebagai mahasiswa</h1>
                    <form method="post" action="{{ route('register.store') }}">
                        @csrf
                        @foreach ([
                            ['name', 'Nama', 'text', 'name', 255],
                            ['email', 'Email', 'email', 'email', 254],
                            ['password', 'Kata sandi', 'password', 'new-password', null],
                            ['password_confirmation', 'Ulangi kata sandi', 'password', 'new-password', null],
                        ] as [$field, $label, $type, $autocomplete, $maxLength])
                            <div class="mb-3">
                                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                                <input class="form-control @error($field) is-invalid @enderror" id="{{ $field }}"
                                    name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                                    @if ($maxLength) maxlength="{{ $maxLength }}" value="{{ old($field) }}" @endif
                                    @if ($field === 'password') minlength="12" @endif
                                    @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror required>
                                @error($field)
                                    <p class="invalid-feedback" id="{{ $field }}-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                        <button class="btn btn-primary w-100 mt-2" type="submit">Daftar</button>
                    </form>
                </div>
            </div>
            <p class="text-center text-secondary mt-3">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </main>
@endsection
