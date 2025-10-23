<?php
echo "<h2>Data yang dikirimkan dari form metode POST</h2>";
echo "<br>";
if(isset($_POST['nama_lengkap']) && isset($_POST['nim'])) {
    echo "Nama Lengkap: " . $_POST['nama_lengkap'] . "<br>";
    echo "NIM: " . $_POST['nim'];
} else {
    echo "Tidak ada data yang dikirim";
}
?>