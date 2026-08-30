<?php
/**
 * Admin > Pengembalian & Denda
 *
 * @var array $active Peminjaman disetujui dengan status sedang dipinjam/jatuh tempo.
 *   [ 'borrowing_id', 'borrower_name', 'item_name', 'request_date',
 *     'expected_return_date', 'lending_status' ]
 * @var int $finePerDay  Nominal denda per hari keterlambatan (untuk info di header).
 */
$pageTitle  = 'Pengembalian & Denda';
$activeMenu = 'overdue';

$finePerDay = $finePerDay ?? 2000;
$active = $active ?? [];

require __DIR__ . '/../layouts/header.php';
?>

<div class="card monitor-intro">
  <div class="card-header">
    <div>
      <p class="card-title">Monitor Peminjaman Alat</p>
      <p class="card-subtitle">Pantau alat yang sedang dipinjam dan kelola status jatuh tempo.</p>
    </div>
  </div>

  <div class="borrowing-grid">
        <?php if (empty($active)): ?>
          <p class="text-mute">Tidak ada peminjaman aktif saat ini.</p>
        <?php endif; ?>
        <?php foreach ($active as $row): ?>
        <article class="borrowing-card">
          <div class="borrowing-card-head"><span class="catalog-code">TRX-<?= str_pad((string) $row['borrowing_id'], 4, '0', STR_PAD_LEFT) ?></span><span class="badge <?= $row['lending_status'] === 'JATUH_TEMPO' ? 'badge-danger' : 'badge-warning' ?>"><?= $row['lending_status'] === 'JATUH_TEMPO' ? 'Jatuh Tempo' : 'Sedang Dipinjam' ?></span></div>
          <dl class="borrowing-details">
            <div><dt>Nama Peminjam</dt><dd><?= e($row['borrower_name']) ?></dd></div>
            <div><dt>Nama Alat / Barang</dt><dd><?= e($row['item_name']) ?></dd></div>
            <div><dt>Tanggal Pengajuan</dt><dd><?= e($row['request_date']) ?></dd></div>
            <div><dt>Batas Pengembalian</dt><dd><?= e($row['expected_return_date']) ?></dd></div>
          </dl>
          <div class="borrowing-card-actions">
            <?php if ($row['lending_status'] === 'SEDANG_DIPINJAM'): ?>
              <form action="/admin/overdue/<?= (int) $row['borrowing_id'] ?>/mark-overdue" method="POST"><button type="submit" class="btn btn-danger btn-sm">Tandai Jatuh Tempo</button></form>
            <?php endif; ?>
            <form action="/admin/overdue/<?= (int) $row['borrowing_id'] ?>/return" method="POST" data-confirm="Tandai alat ini sudah dikembalikan?"><button type="submit" class="btn btn-navy btn-sm">Proses Pengembalian</button></form>
          </div>
        </article>
        <?php endforeach; ?>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
