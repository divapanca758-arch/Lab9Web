<?php
$total = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>
<section>
  <h2>Dashboard</h2>
  <p>Total pengguna terdaftar: <strong><?= $total ?></strong></p>
  <p>Contoh helper: harga <?= formatRupiah(200000) ?>,
     diskon 15% = <?= formatRupiah(hitungDiskon(200000, 15)) ?></p>
  <a href="<?= e(url('user/list')) ?>">Lihat data pengguna</a>
</section>
