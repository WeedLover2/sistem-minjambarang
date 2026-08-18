<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!function_exists('e')) {
    function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('asset')) {
    function asset(string $path): string { return '/assets/' . ltrim($path, '/'); }
}
$backHref = !empty($_SESSION['role']) ? '/' . strtolower($_SESSION['role'] === 'MURID' ? 'siswa' : $_SESSION['role']) . '/catalog' : '/login';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>403 — Akses Ditolak</title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
  <div class="error-shell">
    <div>
      <p class="error-code">403</p>
      <h1 class="error-title">Akses ditolak</h1>
      <p class="error-desc">Akun kamu tidak memiliki izin untuk mengakses halaman ini. Jika menurut kamu ini keliru, hubungi Administrator Sarpras.</p>
      <a href="<?= e($backHref) ?>" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
  </div>
</body>
</html>
