<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Aplikasi PHP Modular') ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Aplikasi PHP Modular</h1>
    <p>CRUD Pengguna dengan template, helper, dan router</p>
  </header>
  <nav>
    <a class="<?= navAktif('dashboard', $page) ?>" href="<?= e(url('dashboard')) ?>">Dashboard</a>
    <a class="<?= navAktif('user', $page) ?>" href="<?= e(url('user/list')) ?>">Data Pengguna</a>
  </nav>
  <main>
  <?php tampilFlash(); ?>
