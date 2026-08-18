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

/**
 * Variabel opsional dari AuthController::showLogin():
 * @var string|null $error    Pesan error login (username/password salah, dll).
 * @var array        $old     Nilai input sebelumnya, mis. ['username' => '...'].
 */
$error = $error ?? null;
$old   = $old ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — E-Lending SMKN 10 Semarang</title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
  <div class="auth-shell">
    <div class="auth-card">
      <div class="auth-brand">
        <div class="brand-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/></svg>
        </div>
        <div>
          <div class="brand-name">SMKN 10 SEMARANG</div>
          <div class="brand-sub">BAITA ADHI GUNA</div>
        </div>
      </div>

      <h2 class="auth-title">Masuk ke Akun</h2>
      <p class="auth-desc">Sistem Peminjaman Barang &amp; Inventaris Sekolah</p>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
      <?php endif; ?>

      <form action="/login" method="POST">
        <div class="field" style="margin-bottom:16px;">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= e($old['username'] ?? '') ?>" placeholder="Masukkan username" required autofocus>
        </div>
        <div class="field" style="margin-bottom:22px;">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
      </form>

      <p class="auth-footer-note">Lupa password? Hubungi Administrator Sarpras.</p>
    </div>
  </div>
</body>
</html>
