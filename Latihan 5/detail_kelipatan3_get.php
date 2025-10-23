<?php
if(isset($_GET['angka'])) {
    $angka = $_GET['angka'];
    if($angka % 3 == 0) {
        echo "<h2>Hasil: $angka adalah bilangan KELIPATAN 3</h2>";
    } else {
        echo "<h2>Hasil: $angka adalah bilangan BUKAN kelipatan 3</h2>";
    }
} else {
    echo "Tidak ada data yang dikirim";
}
?>