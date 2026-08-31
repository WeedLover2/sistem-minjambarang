<?php
/**
 * Guru > Status Persetujuan Saya
 *
 * @var array $requests  Baris dari tabel `borrowings` milik user login (WHERE user_id = :id).
 *   [ 'borrowing_id', 'item_name', 'request_date', 'expected_return_date',
 *     'quantity', 'approval_status', 'lending_status' ]
 */
$pageTitle  = 'Status Persetujuan Peminjaman Saya';
$activeMenu = 'my-approvals';

$borrowings = $borrowings ?? $requests ?? [];
$statusFilter = $_GET['status'] ?? 'SEMUA';
$filteredBorrowings = array_values(array_filter($borrowings, function (array $borrowing) use ($statusFilter): bool {
  if ($statusFilter === 'SEMUA') {
    return true;
  }

  return ($borrowing['lending_status'] ?? null) === $statusFilter;
}));
$finePerDay = (int) ((new \App\Models\Setting())->get('fine_per_day', 2000));
$activeBorrowings = array_filter($borrowings, fn (array $borrowing): bool => in_array($borrowing['lending_status'] ?? null, ['SEDANG_DIPINJAM', 'JATUH_TEMPO'], true));
$overdueBorrowings = array_filter($borrowings, function (array $borrowing): bool {
  return ($borrowing['lending_status'] ?? null) === 'JATUH_TEMPO'
    || (($borrowing['lending_status'] ?? null) === 'SEDANG_DIPINJAM' && $borrowing['expected_return_date'] < date('Y-m-d'));
});
$totalFine = 0;
foreach ($overdueBorrowings as $borrowing) {
  $totalFine += max(0, (int) ((strtotime('today') - strtotime($borrowing['expected_return_date'])) / 86400)) * $finePerDay;
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="monitor-summary stat-grid">
  <div class="stat-card"><div class="stat-label">Total Barang Dipinjam</div><div class="stat-value"><?= count($activeBorrowings) ?></div></div>
  <div class="stat-card"><div class="stat-label">Barang Jatuh Tempo</div><div class="stat-value accent-red"><?= count($overdueBorrowings) ?></div></div>
  <div class="stat-card"><div class="stat-label">Total Denda</div><div class="stat-value accent-orange">Rp <?= number_format($totalFine, 0, ',', '.') ?></div></div>
</div>

<div class="fine-info-banner">
  <strong>Informasi Denda:</strong> saat ini berlaku denda Rp <?= number_format($finePerDay, 0, ',', '.') ?> per hari untuk keterlambatan pengembalian.
</div>

<div class="card monitor-panel">
  <div class="card-header">
    <div>
      <p class="card-title">Monitor Peminjaman Saya</p>
      <p class="card-subtitle">Pantau alat, batas pengembalian, dan denda Anda.</p>
    </div>
    <nav class="monitor-tabs" aria-label="Filter status peminjaman">
      <?php foreach (['SEMUA' => 'Semua', 'SEDANG_DIPINJAM' => 'Sedang Dipinjam', 'JATUH_TEMPO' => 'Jatuh Tempo', 'SUDAH_KEMBALI' => 'Sudah Dikembalikan'] as $value => $label): ?>
        <a class="monitor-tab <?= $statusFilter === $value ? 'active' : '' ?>" href="?status=<?= $value ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
  <div class="borrowing-monitor-grid">
    <?php if (empty($filteredBorrowings)): ?><p class="text-mute">Tidak ada data peminjaman pada filter ini.</p><?php endif; ?>
    <?php foreach ($filteredBorrowings as $borrowing):
      $lendingStatus = $borrowing['lending_status'] ?? null;
      $isOverdue = $lendingStatus === 'JATUH_TEMPO' || ($lendingStatus === 'SEDANG_DIPINJAM' && $borrowing['expected_return_date'] < date('Y-m-d'));
      $days = (int) ((strtotime($borrowing['expected_return_date']) - strtotime('today')) / 86400);
      $fine = $isOverdue ? max(0, -$days) * $finePerDay : 0;
      $statusLabel = $lendingStatus === 'SUDAH_KEMBALI' ? 'Sudah Dikembalikan' : ($isOverdue ? 'Jatuh Tempo' : ($lendingStatus === 'SEDANG_DIPINJAM' ? 'Sedang Dipinjam' : 'Menunggu Persetujuan'));
      $statusClass = $isOverdue ? 'badge-danger' : ($lendingStatus === 'SUDAH_KEMBALI' ? 'badge-success' : 'badge-warning');
    ?>
    <article class="user-borrowing-card <?= $isOverdue ? 'is-overdue' : '' ?>">
      <div class="user-borrowing-head"><span class="catalog-code">ITEM-<?= (int) $borrowing['item_id'] ?></span><span class="badge <?= $statusClass ?>"><?= $isOverdue ? '!' : '' ?> <?= $statusLabel ?></span></div>
      <h3><?= e($borrowing['item_name']) ?></h3>
      <dl class="user-borrowing-details"><div><dt>Jumlah Barang</dt><dd><?= (int) $borrowing['quantity'] ?></dd></div><div><dt>Tanggal Peminjaman</dt><dd><?= e($borrowing['request_date']) ?></dd></div><div><dt>Batas Pengembalian</dt><dd><?= e($borrowing['expected_return_date']) ?></dd></div></dl>
      <p class="time-alert <?= $isOverdue ? 'overdue' : '' ?>"><?= $isOverdue ? 'Keterlambatan: ' . abs($days) . ' hari' : ($lendingStatus === 'SUDAH_KEMBALI' ? 'Peminjaman telah selesai' : 'Sisa waktu: ' . max(0, $days) . ' hari') ?></p>
      <?php if ($isOverdue): ?><p class="fine-alert">Rincian Denda: Rp <?= number_format($fine, 0, ',', '.') ?> (Rp <?= number_format($finePerDay, 0, ',', '.') ?> / hari)</p><?php endif; ?>
      <?php if ($lendingStatus === 'SUDAH_KEMBALI'): ?><p class="return-date">Tanggal Pengembalian Real: <?= e($borrowing['actual_return_date']) ?></p><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
