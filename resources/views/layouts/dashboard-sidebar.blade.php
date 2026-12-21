<aside class="navbar navbar-vertical navbar-expand-lg d-print-none" aria-label="{{ $dashboardRoute === 'admin.dashboard' ? 'Navigasi admin' : 'Navigasi mahasiswa' }}">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#dashboard-menu" aria-controls="dashboard-menu"
            aria-expanded="false" aria-label="Buka atau tutup menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand" href="{{ route($dashboardRoute) }}">BookSwapping</a>

        <div class="collapse navbar-collapse" id="dashboard-menu">
            <ul class="navbar-nav pt-lg-3">
                @if ($dashboardRoute === 'admin.dashboard')
                    <li @class(['nav-item', 'active' => request()->routeIs($dashboardRoute)])>
                        <a class="nav-link" href="{{ route($dashboardRoute) }}" @if (request()->routeIs($dashboardRoute)) aria-current="page" @endif>
                            <span class="nav-link-icon" aria-hidden="true">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 0h6v6h-6z"/>
                                </svg>
                            </span>
                            <span class="nav-link-title">Dashboard</span>
                        </a>
                    </li>
                    @foreach ($adminModules as $id => $module)
                        <li @class(['nav-item', 'active' => isset($module['route']) && request()->routeIs($module['route'])])>
                            <a class="nav-link" id="{{ $id }}" href="{{ isset($module['route']) ? route($module['route']) : '#'.$id }}">
                                <span class="nav-link-icon" aria-hidden="true">
                                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="{{ $module['icon'] }}"/>
                                    </svg>
                                </span>
                                <span class="nav-link-title">{{ $module['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                @else
                    <li @class(['nav-item', 'active' => request()->routeIs('student.dashboard')])>
                        <a class="nav-link" href="{{ route('student.dashboard') }}"
                            @if (request()->routeIs('student.dashboard')) aria-current="page" @endif>
                            <span class="nav-link-icon" aria-hidden="true">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 10l9-7 9 7v10H3z M9 20v-6h6v6"/>
                                </svg>
                            </span>
                            <span class="nav-link-title">Beranda</span>
                        </a>
                    </li>
                    @foreach ([
                        'bookshelf' => ['Lemari Buku', 'M4 5h6v15H4z M14 5h6v15h-6z', 'books.index'],
                        'catalog' => ['Katalog Buku', 'M4 5h16v14H4z M8 9h8m-8 4h8', 'books.catalog'],
                        'wishlist' => ['Wishlist', 'M12 20S4 15 4 9a4 4 0 0 1 8-1 4 4 0 0 1 8 1c0 6-8 11-8 11z', null],
                    ] as $id => [$label, $icon, $menuRoute])
                        <li @class(['nav-item', 'active' => $menuRoute && (request()->routeIs($menuRoute) || ($id === 'bookshelf' && request()->routeIs('books.create', 'books.edit')))])>
                            <a class="nav-link" id="{{ $id }}" href="{{ $menuRoute ? route($menuRoute) : '#'.$id }}">
                                <span class="nav-link-icon" aria-hidden="true">
                                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="{{ $icon }}"/>
                                    </svg>
                                </span>
                                <span class="nav-link-title">{{ $label }}</span>
                            </a>
                        </li>
                    @endforeach
                    <li @class(['nav-item', 'active' => request()->routeIs('donations.index', 'barters.*')])>
                        <a class="nav-link" href="{{ route('donations.index') }}"
                            @if (request()->routeIs('donations.index', 'barters.*')) aria-current="page" @endif>
                            <span class="nav-link-icon" aria-hidden="true">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 8h15m-4-4 4 4-4 4 M20 16H5m4-4-4 4 4 4"/>
                                </svg>
                            </span>
                            <span class="nav-link-title">Transaksi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="notifications" href="#notifications">
                            <span class="nav-link-icon" aria-hidden="true">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 17h12l-1-3V9a5 5 0 0 0-10 0v5z M10 21h4"/>
                                </svg>
                            </span>
                            <span class="nav-link-title">Notifikasi</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</aside>
