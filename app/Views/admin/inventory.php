<?php
/**
 * Admin > Kelola Stok & Ketersediaan Alat
 *
 * @var array $items  Baris dari tabel `items` JOIN `categories`.
 *   [ 'item_id', 'code', 'name', 'jurusan', 'total_stock', 'borrowed', 'in_stock' (bool) ]
 */
$pageTitle  = 'Manajemen Stok & Ketersediaan Alat';
$activeMenu = 'inventory';

$items = $items ?? [
    ['item_id' => 1, 'code' => 'LAB-RPL-012', 'name' => 'Arduino Uno R3 Starter Kit', 'jurusan' => 'RPL / TKJ', 'total_stock' => 5, 'borrowed' => 2, 'in_stock' => true],
    ['item_id' => 2, 'code' => 'BKL-LAS-004', 'name' => 'Mesin Las SMAW Inverter 160A', 'jurusan' => 'Teknik Kapal', 'total_stock' => 2, 'borrowed' => 2, 'in_stock' => false],
    ['item_id' => 3, 'code' => 'TKR-SCAN-001', 'name' => 'Scanner OBD2 Diagnostic Tool', 'jurusan' => 'Teknik Otomotif', 'total_stock' => 3, 'borrowed' => 1, 'in_stock' => true],
    ['item_id' => 4, 'code' => 'NAV-PREC-003', 'name' => 'Jangka Sorong Mitutoyo Digital', 'jurusan' => 'Nautika', 'total_stock' => 8, 'borrowed' => 0, 'in_stock' => true],
];

require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header">
    <div>
      <p class="card-title">Manajemen Stok Inventaris Peralatan</p>
      <p class="card-subtitle">Ubah ketersediaan unit dan kelola status ketersediaan stok (Tersedia / Out of Stock)</p>
    </div>
    <a href="/admin/inventory/create" class="btn btn-primary"><?= icon('plus', 15) ?> Tambah Unit Baru</a>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Kode Inventaris</th><th>Nama Alat / Peralatan</th><th>Jurusan</th><th>Total Stok</th><th>Dipinjam</th><th>Status Stok</th><th>Aksi Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($items)): ?>
          <tr class="empty-row"><td colspan="7">Belum ada data inventaris.</td></tr>
        <?php endif; ?>
        <?php foreach ($items as $item): ?>
        <tr>
          <td class="cell-strong"><?= e($item['code']) ?></td>
          <td><?= e($item['name']) ?></td>
          <td class="cell-mute"><?= e($item['jurusan']) ?></td>
          <td><?= (int) $item['total_stock'] ?></td>
          <td><?= (int) $item['borrowed'] ?></td>
          <td>
            <?php if ($item['in_stock']): ?>
              <span class="badge badge-success">Tersedia</span>
            <?php else: ?>
              <span class="badge badge-danger">Out of Stock</span>
            <?php endif; ?>
          </td>
          <td>
            <form action="/admin/inventory/<?= (int) $item['item_id'] ?>/toggle-stock" method="POST">
              <?php if ($item['in_stock']): ?>
                <button type="submit" class="btn btn-danger btn-sm">Set Out of Stock</button>
              <?php else: ?>
                <button type="submit" class="btn btn-success btn-sm">Set Tersedia</button>
              <?php endif; ?>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
