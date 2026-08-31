<?php
$pageTitle = 'Tambah Stok';
$activeMenu = 'inventory';
$categories = $categories ?? [];
require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header"><p class="card-title">Tambah Unit Inventaris</p></div>
  <form method="POST" action="/admin/inventory">
    <div class="field"><label for="category_id">Kategori</label><select id="category_id" name="category_id" required><?php foreach ($categories as $category): ?><option value="<?= (int) $category['category_id'] ?>"><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="jurusan_id">Jurusan</label><select id="jurusan_id" name="jurusan_id"><option value="">-- Pilih Jurusan --</option><?php foreach ($jurusan as $item): ?><option value="<?= (int) $item['jurusan_id'] ?>"><?= e($item['name']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="name">Nama Barang</label><input id="name" name="name" required></div>
    <div class="field"><label for="description">Deskripsi</label><textarea id="description" name="description"></textarea></div>
    <div class="field"><label for="location">Lokasi / Ruang Alat</label><input id="location" name="location" placeholder="Contoh: Lab RPL, Bengkel TBSM, Perpustakaan" required></div>
    <div class="field"><label for="total_stock">Total Stok</label><input id="total_stock" name="total_stock" type="number" min="1" required></div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn btn-outline" href="/admin/inventory">Batal</a>
  </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>