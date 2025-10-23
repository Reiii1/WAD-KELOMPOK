<?php
if(isset($_POST['angka'])) {
    $angka = $_POST['angka'];
    if($angka % 2 == 0) {
        echo "<h2>Hasil: $angka adalah bilangan GENAP</h2>";
    } else {
        echo "<h2>Hasil: $angka adalah bilangan GANJIL</h2>";
    }
} else {
    echo "Tidak ada data yang dikirim";
}
?>