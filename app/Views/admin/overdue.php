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

$finePerDay = (int) ($finePerDay ?? 2000);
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

  <div class="fine-setting-card">
    <div class="fine-setting-header">
      <div>
        <div class="fine-label">Denda per Hari</div>
        <div class="fine-value">Rp <?= number_format($finePerDay, 0, ',', '.') ?> / hari</div>
      </div>
      <button type="button" class="btn btn-outline btn-sm" id="toggleFineForm">Edit Denda</button>
    </div>

    <form id="fineForm" class="fine-edit-form" method="POST" action="/admin/overdue/fine">
      <label for="finePerDayInput">Nominal denda per hari</label>
      <div class="fine-edit-row">
        <input id="finePerDayInput" type="number" name="fine_per_day" min="0" step="100" value="<?= (int) $finePerDay ?>" required>
        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
      </div>
    </form>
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

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggleFineForm');
    const fineForm = document.getElementById('fineForm');

    if (toggleBtn && fineForm) {
      fineForm.style.display = 'none';
      toggleBtn.addEventListener('click', function () {
        const isHidden = fineForm.style.display === 'none';
        fineForm.style.display = isHidden ? 'block' : 'none';
        toggleBtn.textContent = isHidden ? 'Tutup' : 'Edit Denda';
      });
    }
  });
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
