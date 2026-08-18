<?php
/**
 * Guru > Status Persetujuan Saya
 *
 * @var array $requests  Baris dari tabel `borrowings` milik user login (WHERE user_id = :id).
 *   [ 'ticket', 'item_name', 'borrow_date', 'return_date', 'purpose',
 *     'status' => 'PENDING' | 'APPROVED' | 'REJECTED',
 *     'pickup_status' (string, hanya relevan jika APPROVED) ]
 */
$pageTitle  = 'Status Persetujuan Peminjaman Saya';
$activeMenu = 'my-approvals';

$requests = $requests ?? [
    ['ticket' => 'TRX-2026-003', 'item_name' => 'Mesin Las SMAW Inverter 160A', 'borrow_date' => '25 Jul 2026', 'return_date' => '27 Jul 2026', 'purpose' => 'Demonstrasi Pengelasan', 'status' => 'APPROVED', 'pickup_status' => 'Siap Diambil'],
    ['ticket' => 'TRX-2026-004', 'item_name' => 'Jangka Sorong Mitutoyo Digital', 'borrow_date' => '26 Jul 2026', 'return_date' => '28 Jul 2026', 'purpose' => 'Pengukuran Presisi Poros', 'status' => 'REJECTED', 'pickup_status' => null],
];

require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header">
    <div>
      <p class="card-title">Status Permohonan Peminjaman Saya</p>
      <p class="card-subtitle">Menampilkan daftar permohonan pinjaman yang Anda ajukan</p>
    </div>
    <span class="badge badge-navy"><?= count($requests) ?> Permohonan Saya</span>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>No. Tiket</th><th>Nama Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Keperluan Praktik</th><th>Status ACC</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($requests)): ?>
          <tr class="empty-row"><td colspan="6">Anda belum pernah mengajukan peminjaman.</td></tr>
        <?php endif; ?>
        <?php foreach ($requests as $r): ?>
        <tr>
          <td class="cell-strong"><?= e($r['ticket']) ?></td>
          <td><?= e($r['item_name']) ?></td>
          <td class="cell-mute"><?= e($r['borrow_date']) ?></td>
          <td class="cell-mute"><?= e($r['return_date']) ?></td>
          <td class="cell-mute"><?= e($r['purpose']) ?></td>
          <td>
            <?php if ($r['status'] === 'APPROVED'): ?>
              <span class="badge badge-success">Disetujui (<?= e($r['pickup_status'] ?? 'Siap Diambil') ?>)</span>
            <?php elseif ($r['status'] === 'REJECTED'): ?>
              <span class="badge badge-danger">Ditolak Sarpras</span>
            <?php else: ?>
              <span class="badge badge-warning">Menunggu ACC</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
