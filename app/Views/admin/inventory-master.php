<?php
$pageTitle = 'Master Kategori & Jurusan';
$activeMenu = 'inventory';
$categories = $categories ?? [];
$jurusan = $jurusan ?? [];
$error = $error ?? null;
require __DIR__ . '/../layouts/header.php';
?>

<?php if ($error): ?>
  <div class="alert alert-danger" style="margin-bottom: 24px;">
    <strong>⚠️ Gagal Menghapus:</strong> <?= e($error) ?>
  </div>
<?php endif; ?>

<div class="card" style="margin-bottom: 24px;">
  <div class="card-header">
    <p class="card-title">Tambah Kategori Barang</p>
  </div>
  <form method="POST" action="/admin/inventory/categories">
    <div class="field"><label for="category_name">Nama Kategori</label><input id="category_name" name="category_name" required></div>
    <div class="field"><label for="category_description">Deskripsi</label><textarea id="category_description" name="category_description" maxlength="120"></textarea></div>
    <button class="btn btn-primary" type="submit">Simpan Kategori</button>
  </form>
</div>

<div class="card" style="margin-bottom: 24px;">
  <div class="card-header">
    <p class="card-title">Tambah Jurusan</p>
  </div>
  <form method="POST" action="/admin/inventory/jurusan">
    <div class="field"><label for="jurusan_name">Nama Jurusan</label><input id="jurusan_name" name="jurusan_name" required></div>
    <div class="field"><label for="jurusan_description">Deskripsi</label><textarea id="jurusan_description" name="jurusan_description" maxlength="120"></textarea></div>
    <button class="btn btn-primary" type="submit">Simpan Jurusan</button>
  </form>
</div>

<div class="card">
  <div class="card-header">
    <p class="card-title">Daftar Kategori & Jurusan</p>
  </div>

  <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px;">
    <div>
      <h4>Kategori</h4>
      <?php if (empty($categories)): ?>
        <p class="text-mute">Belum ada kategori.</p>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Deskripsi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($categories as $category): ?>
              <?php $desc = trim((string) ($category['description'] ?? '')); ?>
              <tr>
                <td><?= e($category['name']) ?></td>
                <td><?= e(strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc) ?></td>
                <td>
                  <form action="/admin/inventory/categories/delete" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                    <input type="hidden" name="category_id" value="<?= (int) $category['category_id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <div>
      <h4>Jurusan</h4>
      <?php if (empty($jurusan)): ?>
        <p class="text-mute">Belum ada jurusan.</p>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Deskripsi</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($jurusan as $item): ?>
              <tr>
                <td><?= e($item['name']) ?></td>
                <td><?= e($item['description'] ?? '-') ?></td>
                <td>
                  <form action="/admin/inventory/jurusan/delete" method="POST" onsubmit="return confirm('Hapus jurusan ini?')">
                    <input type="hidden" name="jurusan_id" value="<?= (int) $item['jurusan_id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
