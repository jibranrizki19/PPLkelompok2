/**
 * BookSwapping - Main JavaScript
 * STMIK El Rahma Yogyakarta - Capstone Project
 */

// ============================================================
// CONFIG
// ============================================================
const API_BASE = '/api';
const TOKEN_KEY = 'bs_token';
const USER_KEY = 'bs_user';
const NOTIFICATION_POLL_INTERVAL = 60000; // 60 detik

// ============================================================
// AUTH HELPERS
// ============================================================
const Auth = {
  getToken: () => localStorage.getItem(TOKEN_KEY),
  getUser: () => {
    try { return JSON.parse(localStorage.getItem(USER_KEY)); }
    catch(e) { return null; }
  },
  setSession: (token, user) => {
    localStorage.setItem(TOKEN_KEY, token);
    localStorage.setItem(USER_KEY, JSON.stringify(user));
    // Cookie cadangan untuk shared hosting yang membuang header Authorization.
    document.cookie = 'token=' + encodeURIComponent(token) + '; path=/; SameSite=Lax'
      + (location.protocol === 'https:' ? '; Secure' : '');
  },
  clearSession: () => {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
    document.cookie = 'token=; path=/; max-age=0; SameSite=Lax';
  },
  isLoggedIn: () => !!localStorage.getItem(TOKEN_KEY),
  isAdmin: () => {
    const u = Auth.getUser();
    return u && u.peran === 'admin';
  },
  requireAuth: (redirectTo = '/pages/login.php') => {
    if (!Auth.isLoggedIn()) {
      window.location.href = redirectTo + '?redirect=' + encodeURIComponent(window.location.href);
      return false;
    }
    return true;
  },
  requireAdmin: () => {
    if (!Auth.isAdmin()) {
      window.location.href = '/pages/403.php';
      return false;
    }
    return true;
  }
};

// ============================================================
// API CLIENT
// ============================================================
const Api = {
  async request(method, endpoint, data = null, isFormData = false) {
    const headers = {};
    const token = Auth.getToken();
    if (token) headers['Authorization'] = 'Bearer ' + token;
    if (!isFormData && data) headers['Content-Type'] = 'application/json';

    const opts = { method, headers };
    if (data) {
      opts.body = isFormData ? data : JSON.stringify(data);
    }

    try {
      const res = await fetch(API_BASE + endpoint, opts);
      const json = await res.json();
      
      if (res.status === 401) {
        Auth.clearSession();
        const isAdminArea = window.location.pathname.startsWith('/admin');
        window.location.href = isAdminArea ? '/admin/login.php' : '/pages/login.php';
        return;
      }
      
      return { ok: res.ok, status: res.status, ...json };
    } catch (err) {
      return { ok: false, success: false, message: 'Koneksi gagal. Periksa koneksi internet Anda.' };
    }
  },

  get: (endpoint) => Api.request('GET', endpoint),
  post: (endpoint, data) => Api.request('POST', endpoint, data),
  put: (endpoint, data) => Api.request('PUT', endpoint, data),
  patch: (endpoint, data) => Api.request('PATCH', endpoint, data),
  del: (endpoint) => Api.request('DELETE', endpoint),
  upload: (endpoint, formData) => Api.request('POST', endpoint, formData, true),
};

// ============================================================
// TOAST NOTIFICATIONS
// ============================================================
const Toast = {
  container: null,
  
  init() {
    if (!this.container) {
      this.container = document.createElement('div');
      this.container.className = 'toast-container';
      this.container.setAttribute('aria-live', 'polite');
      document.body.appendChild(this.container);
    }
  },

  show(message, type = 'info', duration = 4000) {
    this.init();
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = { success: '✓', error: '✕', info: 'ℹ', warning: '⚠' };
    toast.innerHTML = `
      <span class="toast-icon">${icons[type] || 'ℹ'}</span>
      <span class="toast-message">${message}</span>
      <button class="toast-close" onclick="this.parentElement.remove()">✕</button>
    `;
    
    this.container.appendChild(toast);
    
    // Animate in
    requestAnimationFrame(() => toast.classList.add('toast-show'));
    
    // Auto remove
    setTimeout(() => {
      toast.classList.remove('toast-show');
      setTimeout(() => toast.remove(), 300);
    }, duration);
  },

  success: (msg) => Toast.show(msg, 'success'),
  error: (msg) => Toast.show(msg, 'error'),
  info: (msg) => Toast.show(msg, 'info'),
  warning: (msg) => Toast.show(msg, 'warning'),
};

// ============================================================
// MODAL
// ============================================================
const Modal = {
  open(id) {
    const el = document.getElementById(id);
    if (el) {
      el.classList.add('modal-open');
      document.body.style.overflow = 'hidden';
      el.querySelector('[data-modal-close]')?.focus();
    }
  },
  close(id) {
    const el = document.getElementById(id);
    if (el) {
      el.classList.remove('modal-open');
      document.body.style.overflow = '';
    }
  },
  closeAll() {
    document.querySelectorAll('.modal.modal-open').forEach(m => m.classList.remove('modal-open'));
    document.body.style.overflow = '';
  }
};

// Close modal on backdrop click
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('modal')) Modal.closeAll();
  if (e.target.dataset.modalClose) Modal.close(e.target.closest('.modal').id);
});

// Close modal on ESC
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') Modal.closeAll();
});

// ============================================================
// SKELETON LOADER
// ============================================================
function createBookSkeleton(count = 12) {
  return Array(count).fill(0).map(() => `
    <div class="book-card skeleton-card" aria-hidden="true">
      <div class="skeleton skeleton-cover"></div>
      <div class="book-card-body">
        <div class="skeleton skeleton-line" style="width:80%"></div>
        <div class="skeleton skeleton-line" style="width:60%;margin-top:6px"></div>
        <div class="skeleton skeleton-line" style="width:40%;margin-top:10px"></div>
      </div>
    </div>
  `).join('');
}

// ============================================================
// SAVED / BOOKMARKED BOOKS (LOCAL)
// ============================================================
const SAVED_KEY = 'bs_saved_books';
const SavedBooks = {
  getAll: () => {
    try { return JSON.parse(localStorage.getItem(SAVED_KEY) || '[]'); }
    catch { return []; }
  },
  has: (id) => SavedBooks.getAll().includes(Number(id)),
  toggle: (id) => {
    const numId = Number(id);
    let list = SavedBooks.getAll();
    let added = false;
    if (list.includes(numId)) {
      list = list.filter(x => x !== numId);
    } else {
      list.push(numId);
      added = true;
    }
    localStorage.setItem(SAVED_KEY, JSON.stringify(list));
    return { added, count: list.length };
  }
};

function toggleSaveBook(id, btn) {
  const { added, count } = SavedBooks.toggle(id);
  if (btn) {
    btn.classList.toggle('saved', added);
    btn.innerHTML = added ? '♥ Tersimpan' : '♡ Simpan';
    btn.setAttribute('aria-pressed', added ? 'true' : 'false');
  }
  const chipCount = document.getElementById('saved-chip-count');
  if (chipCount) chipCount.textContent = count;
  Toast.info(added ? 'Buku disimpan ke daftar favorit.' : 'Buku dihapus dari daftar favorit.');
}

function shareBook(id, judul) {
  const url = `${window.location.origin}/pages/books/detail.php?id=${id}`;
  if (navigator.share) {
    navigator.share({ title: judul, text: `Cek buku "${judul}" di BookSwapping STMIK El Rahma`, url }).catch(() => {});
    return;
  }
  if (navigator.clipboard) {
    navigator.clipboard.writeText(url).then(() => Toast.success('Tautan buku disalin!'));
  } else {
    Toast.info(url);
  }
}

// ============================================================
// BOOK CARD RENDERER
// ============================================================
const COVER_PALETTES = ['#27493A', '#B3380A', '#1F3A8A', '#6B4423', '#3E3A4D'];

function renderBookCard(book, idx = 0) {
  const hasRealPhoto = book.foto_utama && !book.foto_utama.includes('placeholder') && !book.foto_utama.includes('example.com');
  const badgeClass = book.tipe_penawaran === 'hibah' ? 'stamp-hibah' : 'stamp-barter';
  const badgeText = book.tipe_penawaran === 'hibah' ? 'HIBAH' : 'BARTER';
  const isVerified = book.pemilik_terverifikasi;
  const coverBg = COVER_PALETTES[(Number(book.id) || idx) % COVER_PALETTES.length];
  const delay = Math.min(idx * 55, 550);
  const isSaved = SavedBooks.has(book.id);
  const actionLabel = book.tipe_penawaran === 'hibah' ? 'Ajukan' : 'Tukar';

  const coverHtml = hasRealPhoto
    ? `<img src="${escapeHtml(book.foto_utama)}" alt="${escapeHtml(book.judul)}" class="book-cover" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
       <div class="generated-cover" style="display:none;background:${coverBg};">
         <span class="gc-cat">${escapeHtml(book.nama_kategori || book.nama_jurusan || 'BUKU KULIAH')}</span>
         <span class="gc-title">${escapeHtml(book.judul)}</span>
         <span class="gc-author">${escapeHtml(book.pengarang || '')}</span>
       </div>`
    : `<div class="generated-cover" style="background:${coverBg};">
         <span class="gc-cat">${escapeHtml(book.nama_kategori || book.nama_jurusan || 'BUKU KULIAH')}</span>
         <span class="gc-title">${escapeHtml(book.judul)}</span>
         <span class="gc-author">${escapeHtml(book.pengarang || '')}</span>
       </div>`;

  return `
    <article class="book-card" data-book-id="${book.id}" style="animation-delay:${delay}ms">
      <div class="book-cover-wrap">
        <a href="/pages/books/detail.php?id=${book.id}" style="display:block;width:100%;height:100%;text-decoration:none;">
          ${coverHtml}
        </a>
        <span class="stamp stamp-sm ${badgeClass}" aria-label="Tipe: ${badgeText}">${badgeText}</span>
        <div class="book-cover-overlay">
          <span class="slot-overlay-meta">${escapeHtml(book.nama_jurusan || 'UMUM')} · ${book.tahun_terbit || '-'}</span>
          <button type="button" class="slot-btn" style="flex:0 0 auto;padding:4px 9px;font-size:0.72rem;" onclick="event.preventDefault();if(typeof openQuickPreview==='function'){openQuickPreview(${book.id});}">Intip</button>
        </div>
      </div>
      <a href="/pages/books/detail.php?id=${book.id}" class="book-card-link">
        <div class="book-card-body">
          <h3 class="book-title">${escapeHtml(book.judul)}</h3>
          <p class="book-author">${escapeHtml(book.pengarang)}</p>
          <div class="book-meta">
            <span class="book-condition condition-${book.kondisi}">${conditionLabel(book.kondisi)}</span>
            ${book.mata_kuliah ? `<span class="book-course">${escapeHtml(book.mata_kuliah)}</span>` : ''}
          </div>
          <div class="book-owner">
            <img src="${escapeHtml(book.pemilik_foto || '/assets/img/avatar-default.svg')}"
                 alt="" class="owner-avatar" width="20" height="20">
            <span class="owner-name">${escapeHtml(book.pemilik_nama)}</span>
            ${isVerified ? '<span class="badge-verified" title="Terverifikasi">✓</span>' : ''}
            ${book.pemilik_rating > 0 ? `<span class="meta" style="margin-left:auto;">★ ${Number(book.pemilik_rating).toFixed(1)}</span>` : ''}
          </div>
        </div>
      </a>
      <div class="book-card-actions">
        <a href="/pages/books/detail.php?id=${book.id}" class="slot-btn slot-btn-primary">${actionLabel}</a>
        <button type="button" class="slot-btn ${isSaved ? 'saved' : ''}" onclick="toggleSaveBook(${book.id}, this)" aria-pressed="${isSaved ? 'true' : 'false'}">
          ${isSaved ? '♥ Tersimpan' : '♡ Simpan'}
        </button>
        <button type="button" class="slot-btn slot-icon-btn" title="Bagikan tautan" aria-label="Bagikan buku" onclick="shareBook(${book.id}, '${escapeHtml(book.judul).replace(/'/g, "\\'")}')">↗</button>
      </div>
    </article>
  `;
}

// ============================================================
// STAMP COMPONENT
// ============================================================
function renderStamp(text, variant = '', rotationDeg = -2) {
  return `
    <div class="stamp stamp-${variant}" style="transform: rotate(${rotationDeg}deg)" aria-label="${text}">
      <span class="stamp-text">${text}</span>
    </div>
  `;
}

// ============================================================
// PAGINATION
// ============================================================
function renderPagination(meta, onPageChange) {
  if (!meta || meta.total_pages <= 1) return '';
  
  const { current_page, total_pages } = meta;
  let pages = '';
  
  for (let i = 1; i <= total_pages; i++) {
    if (i === 1 || i === total_pages || Math.abs(i - current_page) <= 2) {
      pages += `<button class="page-btn ${i === current_page ? 'page-btn-active' : ''}" 
                        data-page="${i}" onclick="${onPageChange}(${i})">${i}</button>`;
    } else if (Math.abs(i - current_page) === 3) {
      pages += '<span class="page-ellipsis">…</span>';
    }
  }
  
  return `
    <nav class="pagination" aria-label="Navigasi halaman">
      <button class="page-btn" onclick="${onPageChange}(${current_page - 1})" 
              ${current_page <= 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">‹</button>
      ${pages}
      <button class="page-btn" onclick="${onPageChange}(${current_page + 1})" 
              ${current_page >= total_pages ? 'disabled' : ''} aria-label="Halaman selanjutnya">›</button>
    </nav>
  `;
}

// ============================================================
// UTILITY FUNCTIONS
// ============================================================
function escapeHtml(str) {
  if (!str) return '';
  const div = document.createElement('div');
  div.textContent = String(str);
  return div.innerHTML;
}

function conditionLabel(cond) {
  const labels = { baru: 'Baru', baik: 'Baik', cukup: 'Cukup', rusak_ringan: 'Rusak Ringan' };
  return labels[cond] || cond;
}

function timeAgo(dateStr) {
  const now = new Date();
  const date = new Date(dateStr);
  const diff = Math.floor((now - date) / 1000);
  
  if (diff < 60) return 'Baru saja';
  if (diff < 3600) return `${Math.floor(diff/60)} menit lalu`;
  if (diff < 86400) return `${Math.floor(diff/3600)} jam lalu`;
  if (diff < 2592000) return `${Math.floor(diff/86400)} hari lalu`;
  return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
}

function formatDate(dateStr) {
  if (!dateStr) return '-';
  return new Date(dateStr).toLocaleDateString('id-ID', {
    day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
  });
}

function formatPhone(phone) {
  if (!phone) return '';
  return phone.replace(/^0/, '62').replace(/[^0-9]/g, '');
}

function generateWALink(phone, message) {
  const p = formatPhone(phone);
  return `https://wa.me/${p}?text=${encodeURIComponent(message)}`;
}

// ============================================================
// NOTIFICATIONS BADGE
// ============================================================
let notificationInterval = null;

async function updateNotificationBadge() {
  if (!Auth.isLoggedIn()) return;
  
  try {
    const res = await Api.get('/notifications/unread-count');
    if (res.success) {
      const badge = document.querySelector('.notification-badge');
      const count = res.data.count;
      if (badge) {
        badge.textContent = count > 99 ? '99+' : count;
        badge.style.display = count > 0 ? 'flex' : 'none';
        badge.setAttribute('aria-label', `${count} notifikasi belum dibaca`);
      }
    }
  } catch (e) { /* silent fail */ }
}

function startNotificationPolling() {
  if (Auth.isLoggedIn() && !Auth.isAdmin()) {
    updateNotificationBadge();
    notificationInterval = setInterval(updateNotificationBadge, NOTIFICATION_POLL_INTERVAL);
  }
}

// ============================================================
// FORM HELPERS
// ============================================================
function showFieldError(inputEl, message) {
  const wrapper = inputEl.closest('.form-group') || inputEl.parentElement;
  let err = wrapper.querySelector('.field-error');
  if (!err) {
    err = document.createElement('p');
    err.className = 'field-error';
    err.setAttribute('role', 'alert');
    wrapper.appendChild(err);
  }
  err.textContent = message;
  inputEl.classList.add('input-error');
  inputEl.setAttribute('aria-invalid', 'true');
}

function clearFieldError(inputEl) {
  const wrapper = inputEl.closest('.form-group') || inputEl.parentElement;
  const err = wrapper.querySelector('.field-error');
  if (err) err.remove();
  inputEl.classList.remove('input-error');
  inputEl.removeAttribute('aria-invalid');
}

function setButtonLoading(btn, isLoading) {
  if (isLoading) {
    btn.disabled = true;
    btn.dataset.originalText = btn.textContent;
    btn.innerHTML = '<span class="spinner" aria-hidden="true"></span> Memproses...';
  } else {
    btn.disabled = false;
    btn.textContent = btn.dataset.originalText || 'Kirim';
  }
}

// ============================================================
// OTP INPUT
// ============================================================
function initOtpInput(containerSelector) {
  const container = document.querySelector(containerSelector);
  if (!container) return;
  
  const inputs = container.querySelectorAll('.otp-input');
  
  inputs.forEach((input, i) => {
    input.addEventListener('input', (e) => {
      const val = e.target.value.replace(/\D/g, '');
      e.target.value = val.slice(-1);
      if (val && i < inputs.length - 1) inputs[i + 1].focus();
    });
    
    input.addEventListener('keydown', (e) => {
      if (e.key === 'Backspace' && !e.target.value && i > 0) {
        inputs[i - 1].focus();
      }
    });
    
    input.addEventListener('paste', (e) => {
      e.preventDefault();
      const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
      paste.split('').slice(0, inputs.length).forEach((c, j) => {
        if (inputs[j]) inputs[j].value = c;
      });
      const lastFilled = Math.min(paste.length, inputs.length - 1);
      inputs[lastFilled].focus();
    });
  });
  
  return {
    getValue: () => Array.from(inputs).map(i => i.value).join(''),
    clear: () => inputs.forEach(i => i.value = '')
  };
}

// ============================================================
// FILE UPLOAD WITH PREVIEW
// ============================================================
function initFileUpload(config) {
  const { dropzone, input, previewContainer, maxFiles = 3, endpoint, onUpload } = config;
  
  if (!dropzone) return;
  
  dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('drag-over'); });
  dropzone.addEventListener('dragleave', () => dropzone.classList.remove('drag-over'));
  dropzone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropzone.classList.remove('drag-over');
    handleFiles(e.dataTransfer.files);
  });
  
  dropzone.addEventListener('click', () => input?.click());
  input?.addEventListener('change', (e) => handleFiles(e.target.files));
  
  async function handleFiles(files) {
    const previews = previewContainer.querySelectorAll('.preview-item');
    if (previews.length >= maxFiles) {
      Toast.warning(`Maksimal ${maxFiles} foto`);
      return;
    }
    
    for (const file of Array.from(files).slice(0, maxFiles - previews.length)) {
      if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        Toast.error('Hanya JPG, PNG, atau WebP yang diizinkan');
        continue;
      }
      if (file.size > 2097152) {
        Toast.error(`${file.name}: Ukuran maksimal 2MB`);
        continue;
      }
      await uploadFile(file);
    }
  }
  
  async function uploadFile(file) {
    const previewId = 'preview-' + Date.now();
    const previewEl = document.createElement('div');
    previewEl.className = 'preview-item preview-uploading';
    previewEl.id = previewId;
    previewEl.innerHTML = `
      <div class="preview-progress"><div class="progress-bar"></div></div>
      <span class="preview-name">${escapeHtml(file.name)}</span>
    `;
    previewContainer.appendChild(previewEl);
    
    const fd = new FormData();
    fd.append('foto', file);
    
    const res = await Api.upload(endpoint, fd);
    
    if (res.success) {
      const { url, public_id } = res.data;
      previewEl.className = 'preview-item preview-done';
      previewEl.innerHTML = `
        <img src="${escapeHtml(url)}" alt="${escapeHtml(file.name)}" class="preview-img">
        <button type="button" class="preview-remove" onclick="removePreview('${previewId}', '${escapeHtml(public_id)}')">✕</button>
        <input type="hidden" name="foto_urls[]" value="${escapeHtml(url)}">
        <input type="hidden" name="foto_public_ids[]" value="${escapeHtml(public_id)}">
      `;
      onUpload && onUpload({ url, public_id });
    } else {
      previewEl.remove();
      Toast.error(res.message || 'Gagal mengunggah foto');
    }
  }
}

function removePreview(previewId, publicId) {
  document.getElementById(previewId)?.remove();
  // Optionally call API to delete the uploaded file
}

// ============================================================
// RATING STARS
// ============================================================
function initRatingStars(containerSelector, inputName = 'bintang') {
  const container = document.querySelector(containerSelector);
  if (!container) return;
  
  let currentRating = 0;
  
  for (let i = 1; i <= 5; i++) {
    const star = document.createElement('button');
    star.type = 'button';
    star.className = 'rating-star';
    star.dataset.value = i;
    star.setAttribute('aria-label', `${i} bintang`);
    star.innerHTML = '★';
    
    star.addEventListener('click', () => {
      currentRating = i;
      updateStars();
    });
    
    star.addEventListener('mouseover', () => highlightStars(i));
    star.addEventListener('mouseout', () => highlightStars(currentRating));
    
    container.appendChild(star);
  }
  
  const hiddenInput = document.createElement('input');
  hiddenInput.type = 'hidden';
  hiddenInput.name = inputName;
  container.appendChild(hiddenInput);
  
  function updateStars() {
    highlightStars(currentRating);
    hiddenInput.value = currentRating;
  }
  
  function highlightStars(n) {
    container.querySelectorAll('.rating-star').forEach((s, i) => {
      s.classList.toggle('star-active', i < n);
    });
  }
  
  return { getValue: () => currentRating };
}

// ============================================================
// COUNTER ANIMATION (dashboard)
// ============================================================
function animateCounter(el, target, duration = 1200) {
  const start = 0;
  const startTime = performance.now();
  
  function update(currentTime) {
    const elapsed = currentTime - startTime;
    const progress = Math.min(elapsed / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
    el.textContent = Math.round(eased * target).toLocaleString('id-ID');
    if (progress < 1) requestAnimationFrame(update);
  }
  
  requestAnimationFrame(update);
}

function initCounterAnimation() {
  const counters = document.querySelectorAll('[data-counter]');
  if (!counters.length) return;
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = parseInt(entry.target.dataset.counter, 10);
        animateCounter(entry.target, target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  
  counters.forEach(el => observer.observe(el));
}

// ============================================================
// TRANSACTION STATUS HELPERS
// ============================================================
function txStatusLabel(status) {
  const labels = {
    menunggu: 'Menunggu', disetujui: 'Disetujui', ditolak: 'Ditolak',
    dibatalkan: 'Dibatalkan', selesai: 'Selesai'
  };
  return labels[status] || status;
}

function txStatusVariant(status) {
  const v = { menunggu: 'amber-ink', disetujui: 'moss', ditolak: 'danger', dibatalkan: 'slate-ink', selesai: 'blue-ink' };
  return v[status] || '';
}

// ============================================================
// URL PARAMS
// ============================================================
function getUrlParam(key) {
  return new URLSearchParams(window.location.search).get(key);
}

function setUrlParams(params) {
  const url = new URL(window.location);
  Object.entries(params).forEach(([k, v]) => {
    if (v !== null && v !== undefined && v !== '') {
      url.searchParams.set(k, v);
    } else {
      url.searchParams.delete(k);
    }
  });
  history.pushState({}, '', url);
}

// ============================================================
// INIT
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
  startNotificationPolling();
  initCounterAnimation();
  
  // Handle offline/online
  window.addEventListener('offline', () => Toast.warning('Koneksi terputus'));
  window.addEventListener('online', () => Toast.success('Koneksi kembali'));
});


// ============================================================
// SMOOTH PAGE TRANSITIONS (fallback for non-VT browsers)
// ============================================================
document.addEventListener('click', (e) => {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if ('CSS' in window && CSS.supports && CSS.supports('view-transition-name', 'root') && document.startViewTransition) {
    // Native @view-transition handles cross-document transitions when supported;
    // still add subtle exit class if not handled by MPA VT
  }
  const link = e.target.closest('a[href]');
  if (!link) return;
  if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
  if (link.target === '_blank' || link.hasAttribute('download')) return;

  const href = link.getAttribute('href');
  if (!href || href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('https://wa.me')) return;

  try {
    const dest = new URL(link.href, window.location.href);
    if (dest.origin !== window.location.origin) return;
    if (dest.pathname === window.location.pathname && dest.search === window.location.search && dest.hash) return;

    e.preventDefault();
    document.body.classList.add('page-leaving');
    setTimeout(() => {
      window.location.href = dest.href;
    }, 130);
  } catch (_) {}
});

window.addEventListener('pageshow', () => {
  document.body.classList.remove('page-leaving');
});
