@extends('layouts.base')

@section('color-theme', 'dark')
@section('title', $heading)

@section('body')
    <div class="page">
        @include('layouts.dashboard-sidebar', ['dashboardRoute' => $dashboardRoute, 'adminModules' => $adminModules ?? []])

        <div class="page-wrapper">
            <header class="navbar navbar-expand-lg d-print-none">
                <div class="container-xl">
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
