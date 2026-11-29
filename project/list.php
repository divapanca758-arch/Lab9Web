<?php
$users = $pdo->query('SELECT id, nama, email, created_at FROM users ORDER BY id DESC')->fetchAll();
?>
<section>
  <h2>Data Pengguna</h2>
  <a class="btn" href="<?= e(url('user/add')) ?>">Tambah Pengguna</a>

  <table>
    <tr><th>No</th><th>Nama</th><th>Email</th><th>Dibuat</th><th>Aksi</th></tr>
    <?php if (!$users): ?>
      <tr><td colspan="5">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($users as $i => $u): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e(ringkasTeks($u['nama'], 30)) ?></td>
        <td><?= e($u['email']) ?></td>
        <td><?= e($u['created_at']) ?></td>
        <td>
          <a href="<?= e(url('user/edit', ['id' => $u['id']])) ?>">Ubah</a>
          <form class="inline" method="post" action="<?= e(url('user/delete')) ?>"
                onsubmit="return confirm('Hapus data ini?')">
            <?= csrfField() ?>
            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
            <button type="submit" class="danger">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</section>
