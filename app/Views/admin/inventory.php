<?php
/**
 * Admin > Kelola Stok & Ketersediaan Alat
 *
 * @var array $items  Baris dari tabel `items` JOIN `categories`.
 *   [ 'item_id', 'code', 'name', 'jurusan', 'total_stock', 'borrowed', 'in_stock' (bool) ]
 */
$pageTitle  = 'Manajemen Stok & Ketersediaan Alat';
$activeMenu = 'inventory';

$items = $items ?? [];

require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header">
    <div>
      <p class="card-title">Manajemen Stok Inventaris Peralatan</p>
      <p class="card-subtitle">Ubah ketersediaan unit dan kelola status ketersediaan stok (Tersedia / Out of Stock)</p>
    </div>
    <div style="display:flex; gap:12px; flex-wrap:wrap;">
      <a href="/admin/inventory/create" class="btn btn-primary"><?= icon('plus', 15) ?> Tambah Unit Baru</a>
      <a href="/admin/inventory/master" class="btn btn-outline"><?= icon('folder', 15) ?> Kelola Kategori & Jurusan</a>
    </div>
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
          <td class="cell-strong">ITEM-<?= (int) $item['item_id'] ?></td>
          <td><?= e($item['name']) ?></td>
          <td class="cell-mute"><?= e($item['jurusan_name'] ?? $item['category_name']) ?></td>
          <td><?= (int) $item['total_stock'] ?></td>
          <td><?= (int) $item['total_stock'] - (int) $item['available_stock'] ?></td>
          <td>
            <?php if ((int) $item['available_stock'] > 0): ?>
              <span class="badge badge-success">Tersedia</span>
            <?php else: ?>
              <span class="badge badge-danger">Out of Stock</span>
            <?php endif; ?>
          </td>
          <td>
            <form action="/admin/inventory/<?= (int) $item['item_id'] ?>/toggle-stock" method="POST">
              <?php if ((int) $item['available_stock'] > 0): ?>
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
