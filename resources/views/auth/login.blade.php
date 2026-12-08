@extends('layouts.base')

@section('title', 'Masuk')
@section('body-class', 'd-flex flex-column')

@section('body')
    <main class="page page-center" id="main-content" tabindex="-1">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <span class="navbar-brand">BookSwapping</span>
            </div>
            <div class="card card-md">
                <div class="card-body">
                    <h1 class="h2 text-center mb-4">Masuk</h1>
                    @if (session('status'))
                        <div class="alert alert-success" role="status">{{ session('status') }}</div>
                    @endif
                    <form method="post" action="{{ route('login.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                                type="email" value="{{ old('email') }}" autocomplete="username" maxlength="254"
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror required>
                            @error('email')
                                <p class="invalid-feedback" id="email-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="password">Kata sandi</label>
                            <input class="form-control @error('password') is-invalid @enderror" id="password"
                                name="password" type="password" autocomplete="current-password"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror required>
                            @error('password')
                                <p class="invalid-feedback" id="password-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Masuk</button>
                    </form>
                </div>
            </div>
            @if (Route::has('register'))
                <p class="text-center text-secondary mt-3">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            @endif
        </div>
    </main>
@endsection
