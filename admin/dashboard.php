<?php
$activePage = 'dashboard';
$pageTitle  = 'Dashboard Statistik';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin — BookSwapping</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/admin/assets/admin.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
  <div class="admin-layout">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <div class="admin-main">
      <?php include __DIR__ . '/includes/admin_header.php'; ?>
      <main class="admin-content">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
          <h2 style="font-family:Fraunces,serif;">Ringkasan Aktivitas</h2>
          <form id="period-form" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <input type="date" id="start-date" class="form-control">
            <span>s/d</span>
            <input type="date" id="end-date" class="form-control">
            <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
          </form>
        </div>

        <div class="stats-grid" id="stats-cards" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:24px;"></div>

        <div class="card" style="padding:20px;margin-bottom:24px;">
          <h3 style="margin-bottom:12px;">Grafik Transaksi Selesai</h3>
          <div style="height:280px;position:relative;">
            <canvas id="txChart"></canvas>
          </div>
        </div>
      </main>
    </div>
  </div>
  <script src="/assets/js/app.js?v=20261129"></script>
  <script>
    if (!Auth.requireAdmin()) throw new Error('Forbidden');
    let chartInstance = null;

    async function loadDashboard() {
      const s = document.getElementById('start-date').value;
      const e = document.getElementById('end-date').value;
      if (s && e && s > e) return Toast.error('Tanggal awal tidak boleh melewati tanggal akhir.');

      const params = new URLSearchParams();
      if (s) params.set('start_date', s);
      if (e) params.set('end_date', e);

      const res = await Api.get('/admin/dashboard?' + params.toString());
      if (!res.success) return Toast.error(res.message || 'Gagal memuat dashboard.');

      const d = res.data || {};
      const stat = d.statistik || d;
      const stats = [
        { label: 'Total Pengguna', val: stat.total_users ?? 0, link: '/admin/master.php?tab=users' },
        { label: 'Buku Terdaftar', val: stat.total_books ?? stat.total_buku ?? 0, link: '#' },
        { label: 'Hibah Selesai', val: stat.hibah_selesai ?? 0, link: '#' },
        { label: 'Barter Selesai', val: stat.barter_selesai ?? 0, link: '#' },
        { label: 'Antrean KTM', val: stat.antrean_ktm ?? stat.antrean_ktm_menunggu ?? 0, link: '/admin/verifikasi.php' },
        { label: 'Laporan Baru', val: stat.laporan_baru ?? 0, link: '/admin/moderasi.php' },
      ];

      document.getElementById('stats-cards').innerHTML = stats.map(st => `
        <a href="${st.link}" class="stat-card" style="display:block;text-decoration:none;color:inherit;padding:16px;background:var(--paper-2,#EBE2D0);border-left:4px solid #B3380A;border-radius:4px;">
          <div style="font-size:0.85rem;color:#5A5448;">${st.label}</div>
          <div data-counter="${st.val}" style="font-family:Fraunces,serif;font-size:2rem;font-weight:700;margin-top:4px;">0</div>
        </a>
      `).join('');
      initCounterAnimation();

      const series = d.grafik || d.chart || [];
      const ctx = document.getElementById('txChart').getContext('2d');
      if (chartInstance) chartInstance.destroy();
      chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: series.length ? series.map(x => x.tanggal || x.date) : ['Belum ada data'],
          datasets: [{
            label: 'Transaksi',
            data: series.length ? series.map(x => Number(x.jumlah || x.count || 0)) : [0],
            backgroundColor: '#B3380A',
            borderRadius: 4,
            maxBarThickness: 48
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(27,26,23,0.08)' } }
          }
        }
      });
    }

    document.getElementById('period-form').addEventListener('submit', (e) => { e.preventDefault(); loadDashboard(); });
    document.addEventListener('DOMContentLoaded', loadDashboard);
  </script>
</body>
</html>
