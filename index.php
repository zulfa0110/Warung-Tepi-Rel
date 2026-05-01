<?php
require_once 'config.php';

if (!isLoggedIn()) {
    $page = 'login';
} else {
    if (isset($_GET['p'])) {
        $page = clean($_GET['p']);
    } else {
        if (isAdmin()) {
            header("Location: ?p=admin_dashboard");
            exit;
        } else {
            header("Location: ?p=kasir");
            exit;
        }
    }
}

$admin_pages = ['admin_dashboard', 'admin_menu', 'admin_kategori', 'admin_laporan', 'admin_transaksi', 'admin_pengaturan'];
$kasir_pages = ['kasir', 'cetak_struk'];
$public_pages = ['login', 'logout'];

if (in_array($page, $admin_pages) && !isAdmin()) {
    header("Location: ?p=kasir");
    exit;
}

if (in_array($page, $kasir_pages) && !isLoggedIn()) {
    header("Location: ?p=login");
    exit;
}

$file = "pages/{$page}.php";
if (file_exists($file)) {
    include $file;
} else {
    echo "<h1>404 - Halaman tidak ditemukan</h1>";
}