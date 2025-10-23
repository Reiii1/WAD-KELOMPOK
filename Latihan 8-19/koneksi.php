<?php
/*
Port yang digunakan pada program ini adalah 8111.
Jika tidak mengubah port pada XAMPP maka tidak perlu menambahkan 8111
*/
$host = 'localhost:3306';
$db = 'demo_ajax';
$dbuser = 'root';
$dbpass = "";
$mysqli = mysqli_connect($host, $dbuser, $dbpass, $db);

// Cek koneksi
if (!$mysqli) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>