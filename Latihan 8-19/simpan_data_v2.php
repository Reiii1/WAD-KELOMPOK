<?php
include_once('koneksi.php');

// Debug info
error_log("simpan_data_v2.php diakses");
error_log("POST data: " . print_r($_POST, true));

if (isset($_POST['name']) && !empty($_POST['name']) && isset($_POST['email']) && !empty($_POST['email'])) {
    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);
    
    // Gunakan prepared statement untuk keamanan
    $stmt = mysqli_prepare($mysqli, "INSERT INTO demo_crud (nama, email) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $name, $email);
    
    if(mysqli_stmt_execute($stmt)){
        echo "Data berhasil disimpan";
        error_log("Data V2 berhasil disimpan: $name, $email");
    } else {
        echo "Error: Gagal menyimpan data";
        error_log("Error V2: " . mysqli_error($mysqli));
    }
    
    mysqli_stmt_close($stmt);
} else {
    echo "Data tidak valid - pastikan semua field terisi";
    error_log("Data V2 tidak valid");
}
?>