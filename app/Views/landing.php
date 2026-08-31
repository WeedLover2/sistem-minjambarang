<?php

declare(strict_types=1);

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$pageTitle = $pageTitle ?? 'Beranda';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — Sistem Inventaris</title>
  <link rel="stylesheet" href="assets/css/landing.css">
</head>
<body class="landing-page">
  <header class="landing-header">
    <div class="container nav-wrap">
      <div class="brand">
        <div class="brand-mark">EL</div>
        <span>E - Lending</span>
      </div>

      <nav class="nav-menu" aria-label="Main navigation">
        <a href="#home">Beranda</a>
        <a href="#catalog">Katalog Barang</a>
        <a href="#jurusan">Jurusan</a>
        <a href="#about">Tentang</a>
      </nav>

      <a href="/login" class="btn btn-primary">Login</a>
    </div>
  </header>

  <main>
    <section id="home" class="hero">
      <div class="container hero-layout">
        <div class="hero-copy">
          <span class="eyebrow">Inventaris sekolah modern</span>
          <h1>Kelola peminjaman alat dan stok per jurusan dengan lebih rapi.</h1>
          <p>Platform inventaris untuk mendukung kebutuhan peminjaman barang sekolah, monitoring pengembalian, serta pengelolaan kebutuhan masing-masing jurusan.</p>

          <div class="hero-actions">
            <a href="#catalog" class="btn btn-secondary">Lihat Katalog Alat</a>
            <a href="/login" class="btn btn-primary">Masuk / Login</a>
          </div>
        </div>

        <div class="hero-visual" aria-label="Ilustrasi inventaris sekolah">
          <div class="visual-card main-card">
            <div class="mini-label">Ketersediaan barang</div>
            <div class="amount">1.248</div>
            <div class="meta-row">
              <span>Ready to use</span>
              <span class="status success">Tersedia</span>
            </div>
          </div>

          <div class="visual-card small-card top-card">
            <span>RPL</span>
            <strong>86 barang</strong>
          </div>

          <div class="visual-card small-card bottom-card">
            <span>TKR</span>
            <strong>73 barang</strong>
          </div>
        </div>
      </div>
    </section>

    <section id="catalog" class="catalog-preview">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow">Katalog barang</span>
          <h2>Barang yang tersedia di berbagai jurusan</h2>
        </div>

        <div class="feature-grid">
          <article class="feature-card">
            <div class="feature-icon">📦</div>
            <h3>Alat Praktik</h3>
            <p>Peralatan laboratorium dan media pembelajaran yang siap dipinjam untuk kebutuhan praktikum.</p>
          </article>

          <article class="feature-card">
            <div class="feature-icon">🧰</div>
            <h3>Perawatan Barang</h3>
            <p>Data stok tercatat dan status peminjaman terpantau agar alat selalu siap digunakan.</p>
          </article>

          <article class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Monitoring Real-time</h3>
            <p>Admin dapat mengelola status pengembalian, denda, dan kebutuhan peminjaman dengan cepat.</p>
          </article>

          <article class="feature-card">
            <div class="feature-icon">🔐</div>
            <h3>Akses Terukur</h3>
            <p>Role guru, siswa, dan admin dibatasi dengan otorisasi sesuai kebutuhan sistem.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="jurusan" class="jurusan-section">
      <div class="container">
        <div class="section-head">
          <span class="eyebrow">Jurusan</span>
          <h2>Kelompok barang berdasarkan kebutuhan jurusan</h2>
        </div>

        <div class="jurusan-grid">
          <div class="jurusan-card">
            <span class="pill">RPL</span>
            <h3>Rekayasa Perangkat Lunak</h3>
            <p>Perangkat digital, alat belajar, dan kebutuhan praktikum teknologi informasi.</p>
          </div>

          <div class="jurusan-card">
            <span class="pill">TKR</span>
            <h3>Teknik Kendaraan Ringan</h3>
            <p>Alat kerja dan perlengkapan otomotif untuk proyek dan pembelajaran praktik.</p>
          </div>

          <div class="jurusan-card">
            <span class="pill">TKJ</span>
            <h3>Teknik Komputer Jaringan</h3>
            <p>Perangkat jaringan, kabel, dan kebutuhan support jaringan dan sistem komputer.</p>
          </div>

          <div class="jurusan-card">
            <span class="pill">TBSM</span>
            <h3>Teknik Bisnis Sepeda Motor</h3>
            <p>Perlengkapan servis, alat kerja, serta kebutuhan pelatihan teknik sepeda motor.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer id="about" class="landing-footer">
    <div class="container footer-wrap">
      <div>
        <div class="brand footer-brand">
          <div class="brand-mark">SI</div>
          <span>Sistem Inventaris</span>
        </div>
        <p>Solusi pengelolaan alat dan barang sekolah yang lebih terstruktur, efisien, dan mudah diawasi.</p>
      </div>

      <div class="footer-links">
        <a href="#home">Beranda</a>
        <a href="#catalog">Katalog</a>
        <a href="#jurusan">Jurusan</a>
        <a href="/login">Login</a>
      </div>
    </div>

    <div class="container copyright">
      © 2026 Sistem Inventaris. All rights reserved.
    </div>
  </footer>
</body>
</html>