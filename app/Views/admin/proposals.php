<?php
/**
 * Admin > Usulan Barang Baru
 *
 * @var array $proposals  Baris dari tabel `item_proposals` JOIN `users`, status = PENDING.
 *   [ 'proposal_id', 'item_name', 'full_name', 'role', 'justification' ]
 */
$pageTitle  = 'Daftar Usulan Alat Baru (Admin)';
$activeMenu = 'proposals';

$proposals = $proposals ?? [];

require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header">
    <div>
      <p class="card-title">Usulan Alat Baru Dari Guru</p>
      <p class="card-subtitle">Daftar pengajuan alat baru yang masuk ke Sarpras</p>
    </div>
  </div>

  <?php if (empty($proposals)): ?>
    <p class="text-mute" style="font-size:13.5px;">Belum ada usulan alat baru yang masuk.</p>
  <?php endif; ?>

  <?php foreach ($proposals as $p): ?>
  <div class="card" style="box-shadow:none;margin-bottom:14px;">
    <div class="card-header" style="margin-bottom:0;align-items:center;">
      <div>
        <p class="card-subtitle mb-0">REQ-<?= str_pad((string) $p['proposal_id'], 4, '0', STR_PAD_LEFT) ?></p>
        <p class="card-title" style="margin-top:2px;"><?= e($p['item_name']) ?></p>
        <p class="card-subtitle mb-0">
          Pemohon: <?= e($p['full_name']) ?><?= !empty($p['role']) ? ' (' . e($p['role']) . ')' : '' ?>
        </p>
        <?php if (!empty($p['justification'])): ?>
          <p class="card-subtitle" style="margin-top:6px;"><?= e($p['justification']) ?></p>
        <?php endif; ?>
      </div>
      <div class="table-actions">
        <form action="/admin/proposals/<?= (int) $p['proposal_id'] ?>/reject" method="POST" data-confirm="Tolak usulan ini?">
          <button type="submit" class="btn btn-outline btn-sm">Tolak</button>
        </form>
        <form action="/admin/proposals/<?= (int) $p['proposal_id'] ?>/approve" method="POST">
          <button type="submit" class="btn btn-success btn-sm">Setujui</button>
        </form>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
