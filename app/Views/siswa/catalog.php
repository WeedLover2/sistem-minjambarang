<?php
/**
 * Siswa > Katalog Barang
 *
 * @var array  $items      Baris dari tabel `items` JOIN `categories`.
 *   [ 'item_id', 'name', 'description', 'category_name', 'available_stock' ]
 * @var array  $jurusanList  Daftar jurusan untuk filter dropdown.
 * @var string $selectedJurusan  Filter aktif (opsional).
 */
$pageTitle  = 'Katalog Barang Inventaris';
$activeMenu = 'catalog';

$jurusanList = $jurusanList ?? [];
$selectedJurusan = $selectedJurusan ?? '';

$items = $items ?? [];

require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header">
    <div>
      <p class="card-title">Katalog Peralatan &amp; Inventaris</p>
      <p class="card-subtitle">Pilih peralatan praktik dan tekan "Pinjam Alat" untuk mengajukan izin</p>
    </div>
    <form action="/siswa/catalog" method="GET">
      <select name="jurusan" class="filter-select" onchange="this.form.submit()">
        <option value="">Semua Jurusan</option>
        <?php foreach ($jurusanList as $j): ?>
          <?php $jurusanName = is_array($j) ? $j['name'] : $j; ?>
          <option value="<?= e($jurusanName) ?>" <?= $selectedJurusan === $jurusanName ? 'selected' : '' ?>><?= e($jurusanName) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
</div>

<div class="catalog-grid">
  <?php if (empty($items)): ?>
    <p class="text-mute" style="font-size:13.5px;">Tidak ada barang yang cocok dengan filter ini.</p>
  <?php endif; ?>
  <?php foreach ($items as $item): ?>
  <div class="catalog-card">
    <div class="catalog-card-top">
      <div>
        <div class="catalog-jurusan"><?= e($item['jurusan_name'] ?? $item['category_name']) ?></div>
        <p class="catalog-name"><?= e($item['name']) ?></p>
      </div>
      <?php if ((int) $item['available_stock'] > 0): ?>
        <span class="badge badge-success">Tersedia (<?= (int) $item['available_stock'] ?>)</span>
      <?php else: ?>
        <span class="badge badge-danger">Habis (Out of Stock)</span>
      <?php endif; ?>
    </div>
    <p class="catalog-desc"><?= e($item['description']) ?></p>
    <div class="catalog-meta"><strong>Lokasi:</strong> <?= e($item['item_location'] ?? 'Belum ditentukan') ?></div>
    <div class="catalog-footer">
      <span class="catalog-code">ITEM-<?= (int) $item['item_id'] ?></span>
      <?php if ((int) $item['available_stock'] > 0): ?>
        <!-- NOTE: mengarah ke form pengajuan peminjaman (kuantitas, tgl kembali, keperluan).
             View ini belum termasuk dalam 17 file yang diminta — tambahkan
             app/Views/siswa/borrow-form.php + CatalogController::borrowForm()/borrow(). -->
        <a href="/siswa/catalog/<?= (int) $item['item_id'] ?>/borrow" class="btn btn-navy btn-sm"><?= icon('box', 14) ?> Pinjam Alat</a>
      <?php else: ?>
        <button class="btn btn-disabled btn-sm" disabled>Stok Habis</button>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
