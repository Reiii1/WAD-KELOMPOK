<?php
if(isset($_GET['angka'])) {
    $angka = $_GET['angka'];
    echo "<h2>Pola untuk angka: $angka</h2>";
    echo "Hasil: ";
    
    for($i = 1; $i <= $angka; $i++) {
        if($i == 1 || $i == $angka) {
            echo "* ";
        } else {
            echo $i . " ";
        }
    }
} else {
    echo "Tidak ada data yang dikirim";
}
?>