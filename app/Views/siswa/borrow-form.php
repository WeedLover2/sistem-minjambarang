<?php
$pageTitle = 'Form Peminjaman';
$activeMenu = 'catalog';
$error = $error ?? null;
require __DIR__ . '/../layouts/header.php';
?>

<?php if ($error): ?>
  <div class="alert alert-danger" style="margin-bottom: 24px;">
    <strong>⚠️ Validasi Gagal:</strong> <?= e($error) ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <div>
      <p class="card-title">Ajukan Peminjaman</p>
      <p class="card-subtitle"><?= e($borrowItem['name']) ?> | Stok tersedia: <?= (int) $borrowItem['available_stock'] ?></p>
    </div>
  </div>
  <form method="POST" action="/siswa/catalog/<?= (int) $borrowItem['item_id'] ?>/borrow">
    <div class="field"><label for="quantity">Jumlah</label><input id="quantity" name="quantity" type="number" min="1" max="<?= (int) $borrowItem['available_stock'] ?>" value="1" required></div>
    <div class="field"><label for="expected_return_date">Rencana Tanggal Kembali</label><input id="expected_return_date" name="expected_return_date" type="date" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required></div>
    <button class="btn btn-primary" type="submit">Ajukan Peminjaman</button>
    <a class="btn btn-outline" href="/siswa/catalog">Batal</a>
  </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>