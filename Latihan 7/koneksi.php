<?php
/*
*/
$host = 'localhost';
$db = 'demo_php';
$user = 'root';
$pass = "";
$mysqli = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$mysqli) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>