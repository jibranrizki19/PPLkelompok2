<?php
/**
 * Admin Header — BookSwapping
 * Requires: $pageTitle (string)
 * Reads admin info from localStorage via inline JS on client side.
 */
$pageTitle = $pageTitle ?? 'Admin Panel';
?>
<header class="admin-header">
  <div class="header-left">
    <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle sidebar">
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24"
           stroke-width="1.8" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
    <h1 class="header-title"><?= htmlspecialchars($pageTitle) ?></h1>
  </div>

  <div class="header-right">
    <div class="admin-user-info">
      <div>
        <div class="user-name" id="headerAdminName">Admin</div>
        <div class="user-role">Administrator</div>
      </div>
      <div class="user-avatar" id="headerAdminAvatar">A</div>
    </div>
    <button class="btn btn-outline btn-sm" id="logoutBtn">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24"
           stroke-width="1.8" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
      </svg>
      Logout
    </button>
  </div>
</header>

<div id="toast-container"></div>

<script>
/* ── Auth Guard ─────────────────────────────────────────── */
(function adminGuard() {
  const token = localStorage.getItem('bs_token');
  const user  = JSON.parse(localStorage.getItem('bs_user') || 'null');
  const role  = user ? (user.peran || user.role) : null;
  if (!token || !user || role !== 'admin') {
    window.location.href = 'login.php';
    return;
  }
  // Populate header
  const nameEl   = document.getElementById('headerAdminName');
  const avatarEl = document.getElementById('headerAdminAvatar');
  const displayName = user.nama || user.name || 'Admin';
  if (nameEl) {
    nameEl.textContent   = displayName;
    avatarEl.textContent = displayName.charAt(0).toUpperCase();
  }
})();

/* ── Logout ─────────────────────────────────────────────── */
document.getElementById('logoutBtn').addEventListener('click', function() {
  localStorage.removeItem('bs_token');
  localStorage.removeItem('bs_user');
  window.location.href = 'login.php';
});

/* ── Global Helpers ─────────────────────────────────────── */
window.getToken = () => localStorage.getItem('bs_token');

window.apiFetch = async (url, options = {}) => {
  const token = getToken();
  const headers = {
    'Content-Type': 'application/json',
    ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
    ...(options.headers || {})
  };
  const res = await fetch(url, { ...options, headers });
  if (res.status === 401) {
    localStorage.removeItem('bs_token');
    localStorage.removeItem('bs_user');
    window.location.href = 'login.php';
    throw new Error('Unauthorized');
  }
  return res;
};

window.showToast = (message, type = 'info') => {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;
  toast.innerHTML = `<span>${message}</span>`;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 3500);
};

window.formatDate = (str) => {
  if (!str) return '-';
  return new Date(str).toLocaleString('id-ID', {
    day: '2-digit', month: 'short', year: 'numeric',
    hour: '2-digit', minute: '2-digit'
  });
};
</script>
