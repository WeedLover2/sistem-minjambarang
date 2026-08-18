<?php
/**
 * Admin > Kelola Pengguna
 *
 * @var array $users  Baris dari tabel `users`.
 *   [ 'user_id', 'username', 'full_name', 'role', 'identity_number' ]
 */
$pageTitle  = 'Kelola Pengguna';
$activeMenu = 'users';

$roleBadge = [
    'ADMIN' => 'badge-navy',
    'GURU'  => 'badge-warning',
    'MURID' => 'badge-success',
];

$users = $users ?? [
    ['user_id' => 1, 'username' => 'admin.sarpras', 'full_name' => 'Administrator Sarpras', 'role' => 'ADMIN', 'identity_number' => '-'],
    ['user_id' => 2, 'username' => 'eko.wahyudi', 'full_name' => 'Drs. Eko Wahyudi', 'role' => 'GURU', 'identity_number' => '19780412 200501 1 003'],
    ['user_id' => 3, 'username' => 'farhan.pratama', 'full_name' => 'M. Farhan Pratama', 'role' => 'MURID', 'identity_number' => '0051234567'],
];

require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header">
    <div>
      <p class="card-title">Daftar Pengguna Sistem</p>
      <p class="card-subtitle">Kelola akun Admin, Guru, dan Siswa yang dapat mengakses sistem</p>
    </div>
    <a href="/admin/users/create" class="btn btn-primary"><?= icon('plus', 15) ?> Tambah Pengguna</a>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Username</th><th>Nama Lengkap</th><th>Role</th><th>NIP / NIS</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
          <tr class="empty-row"><td colspan="5">Belum ada pengguna terdaftar.</td></tr>
        <?php endif; ?>
        <?php foreach ($users as $u): ?>
        <tr>
          <td class="cell-strong"><?= e($u['username']) ?></td>
          <td><?= e($u['full_name']) ?></td>
          <td><span class="badge <?= $roleBadge[$u['role']] ?? 'badge-navy' ?>"><?= e($u['role']) ?></span></td>
          <td class="cell-mute"><?= e($u['identity_number']) ?></td>
          <td>
            <div class="table-actions">
              <a href="/admin/users/<?= (int) $u['user_id'] ?>/edit" class="btn btn-outline btn-sm">Edit</a>
              <form action="/admin/users/<?= (int) $u['user_id'] ?>/delete" method="POST" data-confirm="Hapus pengguna <?= e($u['full_name']) ?>?">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
