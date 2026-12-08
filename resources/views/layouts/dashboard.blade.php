@extends('layouts.base')

@if ($dashboardRoute === 'admin.dashboard')
    @section('color-theme', 'dark')
@endif

@section('body')
    <div class="page">
        @if ($dashboardRoute === 'admin.dashboard')
            <aside class="navbar navbar-vertical navbar-expand-lg d-print-none" aria-label="Navigasi admin">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#dashboard-menu" aria-controls="dashboard-menu"
                        aria-expanded="false" aria-label="Buka atau tutup menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <a class="navbar-brand" href="{{ route($dashboardRoute) }}">BookSwapping</a>

                    <div class="collapse navbar-collapse" id="dashboard-menu">
                        <ul class="navbar-nav pt-lg-3">
                            <li class="nav-item active">
                                <a class="nav-link" aria-current="page" href="{{ route($dashboardRoute) }}">
                                    <span class="nav-link-icon" aria-hidden="true">
                                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 0h6v6h-6z"/>
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">Dashboard</span>
                                </a>
                            </li>
                            @foreach ($adminModules as $id => $module)
                                <li class="nav-item">
                                    <a class="nav-link" id="{{ $id }}" href="#{{ $id }}">
                                        <span class="nav-link-icon" aria-hidden="true">
                                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="{{ $module['icon'] }}"/>
                                            </svg>
                                        </span>
                                        <span class="nav-link-title">{{ $module['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </aside>
        @endif

        <div class="page-wrapper">
            <header class="navbar navbar-expand-lg d-print-none">
                <div class="container-xl">
                    @if ($dashboardRoute === 'student.dashboard')
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#student-menu" aria-controls="student-menu"
                            aria-expanded="false" aria-label="Buka atau tutup menu mahasiswa">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <a class="navbar-brand" href="{{ route($dashboardRoute) }}">BookSwapping</a>
                        <nav class="collapse navbar-collapse order-last order-lg-0" id="student-menu" aria-label="Navigasi mahasiswa">
                            <ul class="navbar-nav">
                                <li class="nav-item @if (request()->routeIs($dashboardRoute)) active @endif">
                                    <a class="nav-link" @if (request()->routeIs($dashboardRoute)) aria-current="page" @endif
                                        href="{{ route($dashboardRoute) }}">Beranda</a>
                                </li>
                                @foreach (['Lemari Buku', 'Wishlist', 'Notifikasi'] as $label)
                                    <li class="nav-item">
                                        <span class="nav-link disabled" role="link" aria-disabled="true">{{ $label }}</span>
                                    </li>
                                @endforeach
                                <li class="nav-item">
                                    <a class="nav-link @if (request()->routeIs('donations.index')) active @endif"
                                        href="{{ route('donations.index') }}"
                                        @if (request()->routeIs('donations.index')) aria-current="page" @endif>Transaksi</a>
                                </li>
                            </ul>
                        </nav>
                    @endif

                    <div class="navbar-nav flex-row ms-auto">
                        <div class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                {{ auth()->user()->name }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <div class="dropdown-item-text">{{ $roleLabel }}</div>
                                <div class="dropdown-divider"></div>
                                @if ($dashboardRoute === 'student.dashboard')
                                    <span class="dropdown-item disabled" role="link" aria-disabled="true">Profil</span>
                                @endif
                                <form method="post" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Keluar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main id="main-content" tabindex="-1">
                <div class="page-header">
                    <div class="container-xl">
                        <h1 class="page-title">{{ $heading }}</h1>
                    </div>
                </div>
                @hasSection('dashboard')
                    <div class="page-body">
                        <div class="container-xl">
                            @yield('dashboard')
                        </div>
                    </div>
                @endif
            </main>
        </div>
    </div>
@endsection
