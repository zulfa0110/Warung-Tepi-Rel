<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'warlok_pos23';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function clean($data)
{
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isKasir()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'kasir';
}

function getPengaturan()
{
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1");
    return mysqli_fetch_assoc($result);
}