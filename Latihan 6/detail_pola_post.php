<?php
if(isset($_POST['angka'])) {
    $angka = $_POST['angka'];
    echo "<h2>Pola untuk angka: $angka</h2>";
    echo "Hasil: ";
    
    for($i = 1; $i <= $angka; $i++) {
        if($i == 1 || $i == $angka) {
            echo $i . " ";
        } else {
            echo "* ";
        }
    }
} else {
    echo "Tidak ada data yang dikirim";
}
?>