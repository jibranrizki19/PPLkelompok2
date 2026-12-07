<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 Tidak Ditemukan — BookSwapping</title>
  <link rel="stylesheet" href="/assets/css/main.css?v=20261129">
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container empty-state" style="padding:80px 16px;">
    <span class="stamp stamp-slate-ink">404 NOT FOUND</span>
    <h1 style="margin-top:16px;">Halaman tidak ditemukan.</h1>
    <p class="text-muted">Tautan yang kamu tuju mungkin sudah dipindahkan atau dihapus.</p>
    <a href="/index.php" class="btn btn-primary mt-4">Kembali ke Beranda</a>
  </main>
  <script src="/assets/js/app.js?v=20261129"></script>
</body>
</html>
