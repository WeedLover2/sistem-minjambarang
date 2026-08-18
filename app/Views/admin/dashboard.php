<?php
/**
 * Admin > Dashboard & Stat
 *
 * @var int $totalEquipment  Total unit alat/inventaris (SUM total_stock).
 * @var int $totalBorrowing  Total transaksi peminjaman (COUNT borrowings).
 */
$pageTitle  = 'Dashboard Analytics';
$activeMenu = 'dashboard';

$totalEquipment = $totalEquipment ?? 0;
$totalBorrowing = $totalBorrowing ?? 0;

require __DIR__ . '/../layouts/header.php';
?>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-label">Total Equipment</div>
    <div class="stat-value"><?= number_format($totalEquipment, 0, ',', '.') ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Peminjaman</div>
    <div class="stat-value accent-green"><?= number_format($totalBorrowing, 0, ',', '.') ?></div>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
