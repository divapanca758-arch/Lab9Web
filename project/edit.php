<?php
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    setFlash('gagal', 'ID pengguna tidak valid.');
    redirect('user/list');
}

$stmt = $pdo->prepare('SELECT id, nama, email FROM users WHERE id = :id');
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();
if (!$user) {
    setFlash('gagal', 'Data pengguna tidak ditemukan.');
    redirect('user/list');
}

$errors = [];
$nama  = $user['nama'];
$email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = postString('nama');
    $email = postString('email');

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    }
    if ($nama === '') {
        $errors[] = 'Nama wajib diisi.';
    }
    if (!validasiEmail($email)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (!$errors) {
        $upd = $pdo->prepare('UPDATE users SET nama = :nama, email = :email WHERE id = :id');
        $upd->execute(['nama' => $nama, 'email' => $email, 'id' => $id]);
        setFlash('sukses', 'Data pengguna berhasil diubah.');
        redirect('user/list');
    }
}
?>
<section>
  <h2>Ubah Pengguna</h2>
  <?php foreach ($errors as $err): ?>
    <div class="alert gagal"><?= e($err) ?></div>
  <?php endforeach; ?>

  <form method="post" action="<?= e(url('user/edit', ['id' => $id])) ?>">
    <?= csrfField() ?>
    <label>Nama</label>
    <input type="text" name="nama" value="<?= e($nama) ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= e($email) ?>" required>
    <button type="submit">Perbarui</button>
    <a href="<?= e(url('user/list')) ?>">Batal</a>
  </form>
</section>
