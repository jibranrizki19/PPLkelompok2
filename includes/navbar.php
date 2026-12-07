<?php
/**
 * Navbar — BookSwapping
 * includes/navbar.php — Navbar partial
 */
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav class="navbar" role="navigation" aria-label="Navigasi utama">
  <div class="container navbar-inner">

    <!-- Logo -->
    <a href="/index.php" class="navbar-logo" aria-label="BookSwapping Beranda">
      Book<span>Swap</span>
    </a>

    <!-- Search (desktop) -->
    <form class="navbar-search hide-mobile" action="/index.php" method="GET" role="search">
      <div class="input-icon-wrap">
        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1 0 6.5 6.5a7.5 7.5 0 0 0 10.6 10.6z"/>
        </svg>
        <input
          type="search"
          name="q"
          class="form-control"
          placeholder="Cari judul, pengarang, mata kuliah…"
          value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
          autocomplete="off"
          aria-label="Cari buku"
        >
      </div>
    </form>

    <!-- Nav links (desktop) -->
    <div class="navbar-links hide-mobile" role="list">
      <a href="/index.php" class="<?= $current_page === 'index' ? 'active' : '' ?>" role="listitem">Katalog</a>
      <a href="/pages/about.php" class="<?= $current_page === 'about' ? 'active' : '' ?>" role="listitem">Tentang</a>
    </div>

    <!-- Actions -->
    <div class="navbar-actions">

      <!-- Not logged in -->
      <div id="nav-guest" style="display:none;" class="flex gap-2">
        <a href="/pages/login.php" class="btn btn-ghost btn-sm hide-mobile">Masuk</a>
        <a href="/pages/register.php" class="btn btn-primary btn-sm">Daftar</a>
      </div>

      <!-- Logged in -->
      <div id="nav-auth" style="display:none;" class="flex items-center gap-2">

        <!-- Bell -->
        <button class="nav-bell" id="nav-bell-btn" aria-label="Notifikasi" aria-haspopup="true">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6.002 6.002 0 0 0-4-5.659V5a2 2 0 1 0-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"/>
          </svg>
          <span class="badge-count" id="notif-count" style="display:none;">0</span>
        </button>

        <!-- Avatar + dropdown -->
        <div class="nav-avatar-wrap">
          <div class="nav-avatar-placeholder" id="nav-avatar-btn" role="button" aria-haspopup="true" aria-expanded="false" tabindex="0">
            <span id="nav-avatar-initial">?</span>
          </div>
          <div class="nav-dropdown" id="nav-dropdown" role="menu" aria-label="Menu pengguna">
            <div style="padding: var(--space-3) var(--space-4);">
              <div style="font-weight:600;font-size:var(--text-sm);" id="nav-username">—</div>
              <div class="meta text-muted" id="nav-email">—</div>
            </div>
            <div class="nav-dropdown-divider"></div>
            <a class="nav-dropdown-item" href="/pages/profile.php" role="menuitem">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z"/></svg>
              Profil Saya
            </a>
            <a class="nav-dropdown-item" href="/pages/shelf.php" role="menuitem">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
              Lemari Buku
            </a>
            <a class="nav-dropdown-item" href="/pages/transactions/index.php" role="menuitem">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 0 2-2h2a2 2 0 0 0 2 2"/></svg>
              Transaksi
            </a>
            <div class="nav-dropdown-divider"></div>
            <button class="nav-dropdown-item danger w-full" id="nav-logout-btn" role="menuitem">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1"/></svg>
              Keluar
            </button>
          </div>
        </div>

      </div><!-- /nav-auth -->

      <!-- Hamburger (mobile) -->
      <button class="nav-hamburger" id="nav-hamburger" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-nav">
        <span></span><span></span><span></span>
      </button>

    </div><!-- /navbar-actions -->
  </div><!-- /navbar-inner -->
</nav>

<!-- Mobile Nav Drawer -->
<div class="mobile-nav" id="mobile-nav" role="dialog" aria-modal="true" aria-label="Menu navigasi">
  <div class="mobile-nav-backdrop" id="mobile-nav-backdrop"></div>
  <div class="mobile-nav-panel">
    <div class="flex items-center justify-between mb-4">
      <span class="navbar-logo">Book<span>Swap</span></span>
      <button class="btn btn-ghost btn-sm" id="mobile-nav-close" aria-label="Tutup menu">✕</button>
    </div>

    <!-- Mobile search -->
    <form action="/index.php" method="GET" role="search">
      <input type="search" name="q" class="form-control" placeholder="Cari buku…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" aria-label="Cari buku">
    </form>

    <nav aria-label="Navigasi mobile">
      <a href="/index.php" class="mobile-nav-link">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11l2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6"/></svg>
        Beranda
      </a>
      <a href="/pages/shelf.php" class="mobile-nav-link" id="mobile-shelf-link" style="display:none;">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        Lemari Buku
      </a>
      <a href="/pages/about.php" class="mobile-nav-link">
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
        Tentang
      </a>
    </nav>

    <div id="mobile-guest" style="display:none;" class="flex flex-col gap-2 mt-4">
      <a href="/pages/login.php" class="btn btn-secondary btn-full">Masuk</a>
      <a href="/pages/register.php" class="btn btn-primary btn-full">Daftar Sekarang</a>
    </div>

    <div id="mobile-auth" style="display:none;" class="flex flex-col gap-2 mt-4">
      <div style="padding: var(--space-3) var(--space-4); background: var(--color-paper); border-radius: var(--radius-md);">
        <div style="font-weight:600;font-size:var(--text-sm);" id="mobile-username">—</div>
        <div class="meta text-muted" id="mobile-email">—</div>
      </div>
      <a href="/pages/transactions/index.php" class="btn btn-ghost btn-full">Transaksi Saya</a>
      <button class="btn btn-danger btn-full" id="mobile-logout-btn">Keluar</button>
    </div>

  </div><!-- /mobile-nav-panel -->
</div><!-- /mobile-nav -->

<script>
/* ---- Navbar Logic ---- */
(function() {
  const token = localStorage.getItem('bs_token');
  const user  = JSON.parse(localStorage.getItem('bs_user') || 'null');

  /* Show/hide guest vs auth sections */
  function setAuthState(loggedIn) {
    document.getElementById('nav-guest').style.display   = loggedIn ? 'none' : 'flex';
    document.getElementById('nav-auth').style.display    = loggedIn ? 'flex' : 'none';
    document.getElementById('mobile-guest').style.display = loggedIn ? 'none' : 'flex';
    document.getElementById('mobile-auth').style.display  = loggedIn ? 'flex'  : 'none';
    if (document.getElementById('mobile-shelf-link'))
      document.getElementById('mobile-shelf-link').style.display = loggedIn ? 'flex' : 'none';

    if (loggedIn && user) {
      const initial = (user.nama || user.email || '?').charAt(0).toUpperCase();
      document.getElementById('nav-avatar-initial').textContent = initial;
      document.getElementById('nav-username').textContent = user.nama || '—';
      document.getElementById('nav-email').textContent    = user.email || '—';
      if (document.getElementById('mobile-username'))
        document.getElementById('mobile-username').textContent = user.nama || '—';
      if (document.getElementById('mobile-email'))
        document.getElementById('mobile-email').textContent = user.email || '—';
    }
  }
  setAuthState(!!(token && user));

  /* Avatar dropdown */
  const avatarBtn = document.getElementById('nav-avatar-btn');
  const dropdown  = document.getElementById('nav-dropdown');
  if (avatarBtn && dropdown) {
    avatarBtn.addEventListener('click', () => {
      const isOpen = dropdown.classList.toggle('open');
      avatarBtn.setAttribute('aria-expanded', isOpen);
    });
    document.addEventListener('click', (e) => {
      if (!avatarBtn.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.remove('open');
        avatarBtn.setAttribute('aria-expanded', 'false');
      }
    });
    avatarBtn.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); avatarBtn.click(); }
    });
  }

  /* Logout */
  function doLogout() {
    localStorage.removeItem('bs_token');
    localStorage.removeItem('bs_user');
    window.location.href = '/pages/login.php';
  }
  document.getElementById('nav-logout-btn')?.addEventListener('click', doLogout);
  document.getElementById('mobile-logout-btn')?.addEventListener('click', doLogout);

  /* Mobile nav */
  const hamburger = document.getElementById('nav-hamburger');
  const mobileNav = document.getElementById('mobile-nav');
  const mobileClose = document.getElementById('mobile-nav-close');
  const mobileBackdrop = document.getElementById('mobile-nav-backdrop');

  function openMobileNav() {
    mobileNav.classList.add('open');
    hamburger.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }
  function closeMobileNav() {
    mobileNav.classList.remove('open');
    hamburger.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }
  hamburger?.addEventListener('click', openMobileNav);
  mobileClose?.addEventListener('click', closeMobileNav);
  mobileBackdrop?.addEventListener('click', closeMobileNav);

  /* Notification polling (every 60s) */
  if (token) {
    function pollNotifications() {
      fetch('/api/notifications/unread-count', {
        headers: { 'Authorization': 'Bearer ' + token }
      })
      .then(r => r.json())
      .then(data => {
        const count = data.data?.count || data.count || 0;
        const badge = document.getElementById('notif-count');
        if (badge) {
          if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'flex';
          } else {
            badge.style.display = 'none';
          }
        }
      })
      .catch(() => {});
    }
    pollNotifications();
    setInterval(pollNotifications, 60000);
  }
})();
</script>
