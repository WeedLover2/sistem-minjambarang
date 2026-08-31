<?php
/**
 * Admin > Dashboard & Stat
 *
 * @var int $totalEquipment       Total unit alat/inventaris (SUM total_stock).
 * @var int $totalGuru            Total pengguna dengan role guru.
 * @var int $totalSiswa           Total pengguna dengan role siswa.
 * @var int $totalBorrowing       Total transaksi peminjaman.
 * @var int $returnedBorrowing    Peminjaman yang sudah dikembalikan.
 * @var int $notReturnedBorrowing Peminjaman yang belum dikembalikan.
 * @var int $overdueBorrowing     Peminjaman yang jatuh tempo.
 */
$pageTitle  = 'Dashboard Analytics';
$activeMenu = 'dashboard';

$totalEquipment = $totalEquipment ?? 0;
$totalGuru = $totalGuru ?? 0;
$totalSiswa = $totalSiswa ?? 0;
$totalBorrowing = $totalBorrowing ?? 0;
$returnedBorrowing = $returnedBorrowing ?? 0;
$notReturnedBorrowing = $notReturnedBorrowing ?? 0;
$overdueBorrowing = $overdueBorrowing ?? 0;
$pendingBorrowing = $pendingBorrowing ?? 0;
$approvedBorrowing = $approvedBorrowing ?? 0;
$rejectedBorrowing = $rejectedBorrowing ?? 0;

require __DIR__ . '/../layouts/header.php';
?>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-label">Total Equipment</div>
    <div class="stat-value"><?= number_format($totalEquipment, 0, ',', '.') ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Guru</div>
    <div class="stat-value accent-blue"><?= number_format($totalGuru, 0, ',', '.') ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Siswa</div>
    <div class="stat-value accent-purple"><?= number_format($totalSiswa, 0, ',', '.') ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Peminjaman</div>
    <div class="stat-value accent-green"><?= number_format($totalBorrowing, 0, ',', '.') ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Sudah Dikembalikan</div>
    <div class="stat-value accent-green"><?= number_format($returnedBorrowing, 0, ',', '.') ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Belum Dikembalikan</div>
    <div class="stat-value accent-orange"><?= number_format($notReturnedBorrowing, 0, ',', '.') ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Jatuh Tempo</div>
    <div class="stat-value accent-red"><?= number_format($overdueBorrowing, 0, ',', '.') ?></div>
  </div>
</div>

<section class="dashboard-chart card">
  <div class="card-header">
    <div>
      <p class="card-title">Ringkasan Status Peminjaman</p>
      <p class="card-subtitle">Perbandingan status seluruh transaksi peminjaman</p>
    </div>
  </div>
  <div class="chart-bars" role="img" aria-label="Grafik status peminjaman">
    <?php
    $chartData = [
        ['label' => 'Menunggu', 'value' => $pendingBorrowing, 'class' => 'bar-warning'],
        ['label' => 'Disetujui', 'value' => $approvedBorrowing, 'class' => 'bar-green'],
        ['label' => 'Dikembalikan', 'value' => $returnedBorrowing, 'class' => 'bar-blue'],
        ['label' => 'Ditolak', 'value' => $rejectedBorrowing, 'class' => 'bar-red'],
    ];
    $chartMax = max(1, ...array_column($chartData, 'value'));
    foreach ($chartData as $bar):
        $height = max(8, (int) round(($bar['value'] / $chartMax) * 100));
    ?>
      <div class="chart-bar-group">
        <div class="chart-bar-value"><?= number_format($bar['value'], 0, ',', '.') ?></div>
        <div class="chart-bar-track"><div class="chart-bar <?= $bar['class'] ?>" style="height: <?= $height ?>%"></div></div>
        <div class="chart-bar-label"><?= e($bar['label']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
