<?php
$pageTitle = 'Edit Pengguna';
$activeMenu = 'users';
require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header"><p class="card-title">Edit Pengguna</p></div>
  <form method="POST" action="/admin/users/<?= (int) $user['user_id'] ?>">
    <div class="field"><label for="username">Username</label><input id="username" value="<?= e($user['username']) ?>" disabled></div>
    <div class="field"><label for="full_name">Nama Lengkap</label><input id="full_name" name="full_name" value="<?= e($user['full_name']) ?>" required></div>
    <div class="field"><label for="role">Role</label><select id="role" name="role" required><option value="ADMIN" <?= $user['role'] === 'ADMIN' ? 'selected' : '' ?>>Admin</option><option value="GURU" <?= $user['role'] === 'GURU' ? 'selected' : '' ?>>Guru</option><option value="MURID" <?= $user['role'] === 'MURID' ? 'selected' : '' ?>>Siswa</option></select></div>
    <div class="field"><label for="identity_number">NIP / NIS</label><input id="identity_number" name="identity_number" value="<?= e($user['identity_number']) ?>"></div>
    <div class="field"><label for="password">Password Baru (Opsional)</label><input id="password" name="password" type="password" placeholder="Kosongkan jika tidak ingin mengubah password"></div>
    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
    <a class="btn btn-outline" href="/admin/users">Batal</a>
  </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>