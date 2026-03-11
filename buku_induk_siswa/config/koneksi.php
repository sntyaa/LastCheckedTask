<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "buku_induk";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal");
}
?>