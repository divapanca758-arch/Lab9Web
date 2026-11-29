<?php
session_start();
ob_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

// Whitelist rute: hanya halaman di sini yang boleh diakses
$routes = [
    'dashboard'   => ['file' => __DIR__ . '/views/dashboard.php',     'title' => 'Dashboard'],
    'user/list'   => ['file' => __DIR__ . '/modules/user/list.php',   'title' => 'Data Pengguna'],
    'user/add'    => ['file' => __DIR__ . '/modules/user/add.php',    'title' => 'Tambah Pengguna'],
    'user/edit'   => ['file' => __DIR__ . '/modules/user/edit.php',   'title' => 'Ubah Pengguna'],
    'user/delete' => ['file' => __DIR__ . '/modules/user/delete.php', 'title' => 'Hapus Pengguna'],
];

$page = $_GET['page'] ?? 'dashboard';

if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $page = '404';
    $title = '404 - Tidak ditemukan';
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $title = $routes[$page]['title'];
    $contentFile = $routes[$page]['file'];
}

require_once __DIR__ . '/views/header.php';
require $contentFile;
require_once __DIR__ . '/views/footer.php';

ob_end_flush();
