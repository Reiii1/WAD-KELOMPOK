<?php
echo "<h2>Data yang dikirimkan dari form metode POST</h2>";
echo "<br>";
if(isset($_GET['nama_lengkap']) && isset($_GET['nim'])) {
    echo "Nama Lengkap: " . $_GET['nama_lengkap'] . "<br>";
    echo "NIM: " . $_GET['nim'];
} else {
    echo "Tidak ada data yang dikirim";
}
?>