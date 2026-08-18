<?php
/**
 * Siswa > Katalog Barang
 *
 * @var array  $items      Baris dari tabel `items` JOIN `categories`.
 *   [ 'item_id', 'code', 'name', 'description', 'jurusan',
 *     'available_stock', 'in_stock' (bool) ]
 * @var array  $jurusanList  Daftar jurusan untuk filter dropdown.
 * @var string $selectedJurusan  Filter aktif (opsional).
 */
$pageTitle  = 'Katalog Barang Inventaris';
$activeMenu = 'catalog';

$jurusanList = $jurusanList ?? ['RPL / TKJ', 'Teknik Kapal', 'Teknik Otomotif', 'Nautika'];
$selectedJurusan = $selectedJurusan ?? '';

$items = $items ?? [
    ['item_id' => 1, 'code' => 'LAB-RPL-012', 'name' => 'Arduino Uno R3 Starter Kit', 'description' => 'Microcontroller, sensor shield & LCD I2C', 'jurusan' => 'RPL / TKJ', 'available_stock' => 3, 'in_stock' => true],
    ['item_id' => 2, 'code' => 'BKL-LAS-004', 'name' => 'Mesin Las SMAW Inverter 160A', 'description' => 'Kedok las otomatis &amp; tang elektroda perkapalan', 'jurusan' => 'Teknik Kapal', 'available_stock' => 0, 'in_stock' => false],
    ['item_id' => 3, 'code' => 'TKR-SCAN-001', 'name' => 'Scanner OBD2 Diagnostic Tool', 'description' => 'Alat diagnosa sensor injeksi kendaraan', 'jurusan' => 'Teknik Otomotif', 'available_stock' => 2, 'in_stock' => true],
    ['item_id' => 4, 'code' => 'NAV-PREC-003', 'name' => 'Jangka Sorong Mitutoyo Digital', 'description' => 'Caliper presisi digital 0.01mm', 'jurusan' => 'Nautika', 'available_stock' => 8, 'in_stock' => true],
];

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
          <option value="<?= e($j) ?>" <?= $selectedJurusan === $j ? 'selected' : '' ?>><?= e($j) ?></option>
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
        <div class="catalog-jurusan"><?= e($item['jurusan']) ?></div>
        <p class="catalog-name"><?= e($item['name']) ?></p>
      </div>
      <?php if ($item['in_stock']): ?>
        <span class="badge badge-success">Tersedia (<?= (int) $item['available_stock'] ?>)</span>
      <?php else: ?>
        <span class="badge badge-danger">Habis (Out of Stock)</span>
      <?php endif; ?>
    </div>
    <p class="catalog-desc"><?= e($item['description']) ?></p>
    <div class="catalog-footer">
      <span class="catalog-code"><?= e($item['code']) ?></span>
      <?php if ($item['in_stock']): ?>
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
