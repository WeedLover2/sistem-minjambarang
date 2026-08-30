<?php
$pageTitle = 'Tambah Pengguna';
$activeMenu = 'users';
require __DIR__ . '/../layouts/header.php';
?>

<div class="card">
  <div class="card-header"><p class="card-title">Tambah Pengguna</p></div>
  <form method="POST" action="/admin/users">
    <div class="field"><label for="username">Username</label><input id="username" name="username" required></div>
    <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
    <div class="field"><label for="full_name">Nama Lengkap</label><input id="full_name" name="full_name" required></div>
    <div class="field"><label for="role">Role</label><select id="role" name="role" required><option value="ADMIN">Admin</option><option value="GURU">Guru</option><option value="MURID">Siswa</option></select></div>
    <div class="field"><label for="identity_number">NIP / NIS</label><input id="identity_number" name="identity_number"></div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a class="btn btn-outline" href="/admin/users">Batal</a>
  </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>