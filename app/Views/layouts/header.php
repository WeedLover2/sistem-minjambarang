<?php
/**
 * Layout: header
 * ---------------------------------------------------------
 * Expected variables (set by the controller before requiring
 * this file, e.g. `extract(['pageTitle' => 'Dashboard', ...])`):
 *
 * @var string $pageTitle   Judul halaman, tampil di topbar.
 * @var string $activeMenu  Key menu aktif (lihat array $menuMap di bawah).
 * @var int    $notifCount  (opsional) jumlah notifikasi belum dibaca.
 *
 * Data user login diambil dari session (diisi oleh AuthController):
 * $_SESSION['user_id'], $_SESSION['full_name'], $_SESSION['role']
 * role ENUM: 'ADMIN' | 'GURU' | 'MURID'
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return '/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('icon')) {
    function icon(string $name, int $size = 17): string
    {
        $paths = [
            'grid'        => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'box'         => '<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/>',
            'check-square'=> '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 12l3 3 5-6"/>',
            'file-text'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h8"/><path d="M8 9h2"/>',
            'layers'      => '<path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
            'rotate-ccw'  => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/>',
            'users'       => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            'search'      => '<circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/>',
            'bell'        => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>',
            'log-out'     => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/>',
            'plus'        => '<path d="M12 5v14"/><path d="M5 12h14"/>',
            'send'        => '<path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/>',
            'check'       => '<path d="M20 6 9 17l-5-5"/>',
            'x'           => '<path d="M18 6 6 18"/><path d="M6 6l12 12"/>',
            'shield'      => '<path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/>',
        ];
        $body = $paths[$name] ?? '';
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $body . '</svg>';
    }
}

$role      = $_SESSION['role'] ?? null;
$fullName  = $_SESSION['full_name'] ?? 'Tamu';
$notifCount = $notifCount ?? 0;
$activeMenu = $activeMenu ?? '';
$pageTitle  = $pageTitle ?? 'E-Lending SMKN 10 Semarang';

$roleLabels = [
    'ADMIN' => ['Administrator Sarpras', 'Full Access Control', 'ADM'],
    'GURU'  => ['Guru / Pengajar', 'Akses Peminjaman & Usulan', 'GRU'],
    'MURID' => ['Siswa', 'Akses Peminjaman & Usulan', 'SIS'],
];
[$roleTitle, $roleSubtitle, $roleInitials] = $roleLabels[$role] ?? ['Pengguna', '', 'US'];

// Menu utama per-role. 'key' dicocokkan dengan $activeMenu untuk highlight aktif.
$menuByRole = [
    'ADMIN' => [
        ['key' => 'dashboard', 'label' => 'Dashboard & Stat', 'href' => '/admin/dashboard', 'icon' => 'grid'],
        ['key' => 'approvals', 'label' => 'Kelola Persetujuan (3 Tabel)', 'href' => '/admin/approvals', 'icon' => 'check-square'],
        ['key' => 'proposals', 'label' => 'Usulan Barang Baru', 'href' => '/admin/proposals', 'icon' => 'file-text'],
    ],
    'GURU' => [
        ['key' => 'catalog', 'label' => 'Katalog Barang', 'href' => '/guru/catalog', 'icon' => 'box'],
        ['key' => 'my-approvals', 'label' => 'Status Persetujuan Saya', 'href' => '/guru/my-approvals', 'icon' => 'check-square'],
        ['key' => 'proposals', 'label' => 'Usulan Barang Baru', 'href' => '/guru/proposals', 'icon' => 'file-text'],
    ],
    'MURID' => [
        ['key' => 'catalog', 'label' => 'Katalog Barang', 'href' => '/siswa/catalog', 'icon' => 'box'],
        ['key' => 'my-approvals', 'label' => 'Status Persetujuan Saya', 'href' => '/siswa/my-approvals', 'icon' => 'check-square'],
        ['key' => 'proposals', 'label' => 'Usulan Barang Baru', 'href' => '/siswa/proposals', 'icon' => 'file-text'],
    ],
];

// Menu khusus admin (section "Administrasi Sarpras")
$adminOnlyMenu = [
    ['key' => 'inventory', 'label' => 'Kelola Stok Inventaris', 'href' => '/admin/inventory', 'icon' => 'layers'],
    ['key' => 'overdue', 'label' => 'Pengembalian & Denda', 'href' => '/admin/overdue', 'icon' => 'rotate-ccw'],
    ['key' => 'users', 'label' => 'Kelola Pengguna', 'href' => '/admin/users', 'icon' => 'users'],
];

$mainMenu = $menuByRole[$role] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> — E-Lending SMKN 10 Semarang</title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=20260830-dashboard">
</head>
<body>
<div class="app-shell">

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon"><?= icon('shield', 20) ?></div>
      <div>
        <div class="brand-name">SMKN 10 SEMARANG</div>
        <div class="brand-sub">BAITA ADHI GUNA</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-label">Navigasi Utama</div>
      <ul>
        <?php foreach ($mainMenu as $item): ?>
        <li>
          <a class="nav-item <?= $activeMenu === $item['key'] ? 'active' : '' ?>" href="<?= e($item['href']) ?>">
            <?= icon($item['icon']) ?>
            <span><?= e($item['label']) ?></span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>

      <?php if ($role === 'ADMIN'): ?>
      <div class="nav-section-label">Administrasi Sarpras</div>
      <ul>
        <?php foreach ($adminOnlyMenu as $item): ?>
        <li>
          <a class="nav-item <?= $activeMenu === $item['key'] ? 'active' : '' ?>" href="<?= e($item['href']) ?>">
            <?= icon($item['icon']) ?>
            <span><?= e($item['label']) ?></span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
      <div class="avatar-badge"><?= e($roleInitials) ?></div>
      <div class="who">
        <div class="name"><?= e($fullName) ?></div>
        <div class="role"><?= e($roleTitle) ?></div>
      </div>
      <form action="/logout" method="POST">
        <button type="submit" class="logout-link" title="Keluar" aria-label="Keluar">
          <?= icon('log-out', 18) ?>
        </button>
      </form>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <h1><?= e($pageTitle) ?></h1>
      <div class="topbar-right">
        <form class="search-box" action="/search" method="GET">
          <?= icon('search', 15) ?>
          <input type="text" name="q" placeholder="Cari barang / kode...">
        </form>
        <a href="/notifications" class="notif-btn" aria-label="Notifikasi">
          <?= icon('bell', 17) ?>
          <?php if ($notifCount > 0): ?>
            <span class="notif-badge"><?= (int) $notifCount ?></span>
          <?php endif; ?>
        </a>
      </div>
    </header>

    <main class="content">
