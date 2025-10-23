<?php
// Nyoba konek ke database dulu
$host = 'localhost:3306';
$db = 'demo_ajax';
$dbuser = 'root';
$dbpass = "";
$mysqli = mysqli_connect($host, $dbuser, $dbpass, $db);

// Cek koneksi berhasil atau enggak
if (!$mysqli) {
    die("Koneksi gagal nih: " . mysqli_connect_error());
}
?>