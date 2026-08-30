<?php
/**
 * Admin > Kelola Persetujuan Peminjaman (3 Tabel)
 *
 * Setiap baris berasal dari tabel `borrowings` JOIN `users` JOIN `items`.
 *
 * @var array $pending   Permohonan approval_status = PENDING.
 *   [ 'borrowing_id', 'full_name', 'role', 'item_name', 'request_date',
 *     'quantity', 'expected_return_date', 'approval_status', 'lending_status' ]
 * @var array $rejected  Permohonan approval_status = REJECTED.
 *   [ 'borrowing_id', 'full_name', 'item_name', 'request_date', 'quantity' ]
 * @var array $approved  Permohonan approval_status = APPROVED.
 *   [ 'borrowing_id', 'full_name', 'item_name', 'request_date', 'expected_return_date', 'lending_status' ]
 */
$pageTitle  = 'Kelola Persetujuan Peminjaman (3 Tabel)';
$activeMenu = 'approvals';

$pending = $pending ?? [];
$rejected = $rejected ?? [];
$approved = $approved ?? [];

require __DIR__ . '/../layouts/header.php';
?>

<!-- 1. Menunggu ACC -->
<section class="approval-section pending">
  <div class="approval-section-head">
    <div class="head-left">
      <div class="icon-circle"><?= icon('rotate-ccw', 16) ?></div>
      <div>
        <div class="head-title">1. Permohonan Menunggu ACC (Pending)</div>
        <div class="head-sub">Permohonan peminjaman baru masuk dari Siswa &amp; Guru</div>
      </div>
    </div>
    <span class="badge badge-warning"><?= count($pending) ?> Pending</span>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>No. Tiket</th><th>Nama Pemohon</th><th>Barang</th><th>Tgl Pinjam</th><th>Jumlah</th><th>Tindakan Admin</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pending)): ?>
          <tr class="empty-row"><td colspan="6">Tidak ada permohonan yang menunggu persetujuan.</td></tr>
        <?php endif; ?>
        <?php foreach ($pending as $row): ?>
        <tr>
          <td class="cell-strong">TRX-<?= str_pad((string) $row['borrowing_id'], 4, '0', STR_PAD_LEFT) ?></td>
          <td><?= e($row['full_name']) ?> <span class="cell-mute">(<?= e($row['role']) ?>)</span></td>
          <td><?= e($row['item_name']) ?></td>
          <td class="cell-mute"><?= e($row['request_date']) ?></td>
          <td class="cell-mute"><?= (int) $row['quantity'] ?></td>
          <td>
            <div class="table-actions">
              <form action="/admin/approvals/<?= (int) $row['borrowing_id'] ?>/reject" method="POST" data-confirm="Tolak permohonan ini?">
                <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
              </form>
              <form action="/admin/approvals/<?= (int) $row['borrowing_id'] ?>/approve" method="POST">
                <button type="submit" class="btn btn-success btn-sm">Setujui (ACC)</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- 2. Riwayat Ditolak -->
<section class="approval-section rejected">
  <div class="approval-section-head">
    <div class="head-left">
      <div class="icon-circle"><?= icon('x', 16) ?></div>
      <div>
        <div class="head-title">2. Riwayat Permohonan Ditolak</div>
        <div class="head-sub">Daftar peminjaman yang tidak disetujui Sarpras</div>
      </div>
    </div>
    <span class="badge badge-danger"><?= count($rejected) ?> Ditolak</span>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>No. Tiket</th><th>Nama Pemohon</th><th>Barang</th><th>Tgl Pinjam</th><th>Alasan/Keperluan</th><th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rejected)): ?>
          <tr class="empty-row"><td colspan="6">Belum ada riwayat permohonan yang ditolak.</td></tr>
        <?php endif; ?>
        <?php foreach ($rejected as $row): ?>
        <tr>
          <td class="cell-strong">TRX-<?= str_pad((string) $row['borrowing_id'], 4, '0', STR_PAD_LEFT) ?></td>
          <td><?= e($row['full_name']) ?></td>
          <td><?= e($row['item_name']) ?></td>
          <td class="cell-mute"><?= e($row['request_date']) ?></td>
          <td class="cell-mute"><?= (int) $row['quantity'] ?></td>
          <td><span class="badge badge-danger">Ditolak</span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- 3. Disetujui -->
<section class="approval-section approved">
  <div class="approval-section-head">
    <div class="head-left">
      <div class="icon-circle"><?= icon('check', 16) ?></div>
      <div>
        <div class="head-title">3. Permohonan Disetujui (Diterima)</div>
        <div class="head-sub">Peralatan siap/sedang dipinjam oleh pemohon</div>
      </div>
    </div>
    <span class="badge badge-success"><?= count($approved) ?> Diterima</span>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>No. Tiket</th><th>Nama Pemohon</th><th>Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status Pengambilan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($approved)): ?>
          <tr class="empty-row"><td colspan="6">Belum ada permohonan yang disetujui.</td></tr>
        <?php endif; ?>
        <?php foreach ($approved as $row): ?>
        <tr>
          <td class="cell-strong">TRX-<?= str_pad((string) $row['borrowing_id'], 4, '0', STR_PAD_LEFT) ?></td>
          <td><?= e($row['full_name']) ?></td>
          <td><?= e($row['item_name']) ?></td>
          <td class="cell-mute"><?= e($row['request_date']) ?></td>
          <td class="cell-mute"><?= e($row['expected_return_date']) ?></td>
          <td><span class="badge badge-success"><?= e($row['lending_status'] ?? 'Menunggu Pengambilan') ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
