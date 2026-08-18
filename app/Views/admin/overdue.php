<?php
/**
 * Admin > Pengembalian & Denda
 *
 * @var array $active    Peminjaman lending_status = SEDANG_DIPINJAM / JATUH_TEMPO.
 *   [ 'borrowing_id', 'ticket', 'borrower_name', 'item_name', 'due_date',
 *     'days_late' (int, 0 jika belum telat), 'fine' (int, rupiah) ]
 * @var int $finePerDay  Nominal denda per hari keterlambatan (untuk info di header).
 */
$pageTitle  = 'Pengembalian & Denda';
$activeMenu = 'overdue';

$finePerDay = $finePerDay ?? 2000;
$active = $active ?? [
    ['borrowing_id' => 2, 'ticket' => 'TRX-2026-002', 'borrower_name' => 'M. Farhan Pratama', 'item_name' => 'Scanner OBD2 Diagnostic Tool', 'due_date' => '22 Jul 2026', 'days_late' => 0, 'fine' => 0],
    ['borrowing_id' => 3, 'ticket' => 'TRX-2026-003', 'borrower_name' => 'Drs. Eko Wahyudi', 'item_name' => 'Mesin Las SMAW Inverter 160A', 'due_date' => '27 Jul 2026', 'days_late' => 3, 'fine' => 6000],
];

require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header">
    <div>
      <p class="card-title">Peminjaman Aktif &amp; Jatuh Tempo</p>
      <p class="card-subtitle">Proses pengembalian alat dan hitung denda keterlambatan (Rp <?= number_format($finePerDay, 0, ',', '.') ?>/hari)</p>
    </div>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>No. Tiket</th><th>Peminjam</th><th>Barang</th><th>Tgl Kembali (Rencana)</th><th>Keterlambatan</th><th>Denda</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($active)): ?>
          <tr class="empty-row"><td colspan="7">Tidak ada peminjaman aktif saat ini.</td></tr>
        <?php endif; ?>
        <?php foreach ($active as $row): ?>
        <tr>
          <td class="cell-strong"><?= e($row['ticket']) ?></td>
          <td><?= e($row['borrower_name']) ?></td>
          <td><?= e($row['item_name']) ?></td>
          <td class="cell-mute"><?= e($row['due_date']) ?></td>
          <td>
            <?php if ($row['days_late'] > 0): ?>
              <span class="badge badge-danger"><?= (int) $row['days_late'] ?> hari</span>
            <?php else: ?>
              <span class="badge badge-success">Tepat Waktu</span>
            <?php endif; ?>
          </td>
          <td class="cell-strong"><?= $row['fine'] > 0 ? 'Rp ' . number_format($row['fine'], 0, ',', '.') : '-' ?></td>
          <td>
            <form action="/admin/overdue/<?= (int) $row['borrowing_id'] ?>/return" method="POST" data-confirm="Tandai barang <?= e($row['item_name']) ?> sudah dikembalikan?">
              <button type="submit" class="btn btn-navy btn-sm">Proses Pengembalian</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
