<?php
/**
 * Guru > Usulan Barang Baru
 *
 * Form ini menulis ke tabel `item_proposals`. Nama & NIP diisi otomatis
 * dari data akun yang sedang login (readonly, bukan input bebas).
 *
 * @var string|null $flashSuccess  Pesan sukses setelah submit (opsional).
 * @var string|null $error         Pesan error validasi (opsional).
 * @var array       $old           Nilai input sebelumnya jika validasi gagal.
 */
$pageTitle  = 'Form Pengajuan Usulan Alat';
$activeMenu = 'proposals';

$flashSuccess = $flashSuccess ?? null;
$error        = $error ?? null;
$old          = $old ?? [];

$applicantName = $_SESSION['full_name'] ?? '';
$applicantNip  = $_SESSION['identity_number'] ?? '';

require __DIR__ . '/../layouts/header.php';
?>

<?php if ($flashSuccess): ?>
  <div class="alert alert-success"><?= e($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card" style="max-width:720px;">
  <div class="card-header">
    <div>
      <p class="card-title">Form Usulan Pengadaan Barang Baru</p>
      <p class="card-subtitle">Guru dapat mengajukan usulan pengadaan alat praktik baru untuk laboratorium.</p>
    </div>
  </div>

  <form action="/guru/proposals" method="POST">
    <div class="form-grid">
      <div class="field">
        <label for="applicant_name">Nama Guru Pemohon</label>
        <input type="text" id="applicant_name" value="<?= e($applicantName) ?>" readonly>
      </div>
      <div class="field">
        <label for="applicant_nip">NIP</label>
        <input type="text" id="applicant_nip" value="<?= e($applicantNip) ?>" readonly>
      </div>
      <div class="field full">
        <label for="item_name">Nama Alat Baru</label>
        <input type="text" id="item_name" name="item_name" value="<?= e($old['item_name'] ?? '') ?>" placeholder="Contoh: Digital Oscilloscope Rigol 100MHz" required>
      </div>
      <div class="field full">
        <label for="justification">Justifikasi Kebutuhan</label>
        <textarea id="justification" name="justification" placeholder="Jelaskan kegunaan untuk praktikum..." required><?= e($old['justification'] ?? '') ?></textarea>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= icon('send', 15) ?> Kirim Usulan</button>
    </div>
  </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
