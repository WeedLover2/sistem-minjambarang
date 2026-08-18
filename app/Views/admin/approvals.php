<?php
/**
 * Admin > Kelola Persetujuan Peminjaman (3 Tabel)
 *
 * Setiap baris berasal dari tabel `borrowings` JOIN `users` JOIN `items`.
 *
 * @var array $pending   Permohonan approval_status = PENDING.
 *   [ 'ticket', 'applicant_name', 'applicant_role', 'item_name',
 *     'borrow_date', 'purpose', 'borrowing_id' ]
 * @var array $rejected  Permohonan approval_status = REJECTED.
 *   [ 'ticket', 'applicant_name', 'item_name', 'borrow_date', 'purpose' ]
 * @var array $approved  Permohonan approval_status = APPROVED.
 *   [ 'ticket', 'applicant_name', 'item_name', 'borrow_date', 'return_date', 'pickup_status' ]
 */
$pageTitle  = 'Kelola Persetujuan Peminjaman (3 Tabel)';
$activeMenu = 'approvals';

$pending  = $pending  ?? [
    ['ticket' => 'TRX-2026-001', 'applicant_name' => 'M. Farhan Pratama', 'applicant_role' => 'siswa', 'item_name' => 'Arduino Uno R3 Starter Kit', 'borrow_date' => '28 Jul 2026', 'purpose' => 'Praktikum IoT Modul 4', 'borrowing_id' => 1],
];
$rejected = $rejected ?? [
    ['ticket' => 'TRX-2026-004', 'applicant_name' => 'Drs. Eko Wahyudi', 'item_name' => 'Jangka Sorong Mitutoyo Digital', 'borrow_date' => '26 Jul 2026', 'purpose' => 'Pengukuran Presisi Poros'],
];
$approved = $approved ?? [
    ['ticket' => 'TRX-2026-002', 'applicant_name' => 'M. Farhan Pratama', 'item_name' => 'Scanner OBD2 Diagnostic Tool', 'borrow_date' => '20 Jul 2026', 'return_date' => '22 Jul 2026', 'pickup_status' => 'Siap Diambil'],
    ['ticket' => 'TRX-2026-003', 'applicant_name' => 'Drs. Eko Wahyudi', 'item_name' => 'Mesin Las SMAW Inverter 160A', 'borrow_date' => '25 Jul 2026', 'return_date' => '27 Jul 2026', 'pickup_status' => 'Siap Diambil'],
];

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
          <th>No. Tiket</th><th>Nama Pemohon</th><th>Barang</th><th>Tgl Pinjam</th><th>Keperluan</th><th>Tindakan Admin</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pending)): ?>
          <tr class="empty-row"><td colspan="6">Tidak ada permohonan yang menunggu persetujuan.</td></tr>
        <?php endif; ?>
        <?php foreach ($pending as $row): ?>
        <tr>
          <td class="cell-strong"><?= e($row['ticket']) ?></td>
          <td><?= e($row['applicant_name']) ?><?= !empty($row['applicant_role']) ? ' <span class="cell-mute">(' . e($row['applicant_role']) . ')</span>' : '' ?></td>
          <td><?= e($row['item_name']) ?></td>
          <td class="cell-mute"><?= e($row['borrow_date']) ?></td>
          <td class="cell-mute"><?= e($row['purpose']) ?></td>
          <td>
            <div class="table-actions">
              <form action="/admin/approvals/<?= (int) $row['borrowing_id'] ?>/reject" method="POST" data-confirm="Tolak permohonan <?= e($row['ticket']) ?>?">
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
          <td class="cell-strong"><?= e($row['ticket']) ?></td>
          <td><?= e($row['applicant_name']) ?></td>
          <td><?= e($row['item_name']) ?></td>
          <td class="cell-mute"><?= e($row['borrow_date']) ?></td>
          <td class="cell-mute"><?= e($row['purpose']) ?></td>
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
          <td class="cell-strong"><?= e($row['ticket']) ?></td>
          <td><?= e($row['applicant_name']) ?></td>
          <td><?= e($row['item_name']) ?></td>
          <td class="cell-mute"><?= e($row['borrow_date']) ?></td>
          <td class="cell-mute"><?= e($row['return_date']) ?></td>
          <td><span class="badge badge-success"><?= e($row['pickup_status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
