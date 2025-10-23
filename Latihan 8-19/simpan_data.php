<?php
include_once('koneksi.php');

// Debug: Tampilkan data yang diterima
error_log("Data POST: " . print_r($_POST, true));

if (isset($_POST['name']) && isset($_POST['email'])) {
    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);
    
    // Debug
    error_log("Name: $name, Email: $email");
    
    // Pastikan menggunakan nama kolom yang benar (nama, bukan name)
    $sql = "INSERT INTO demo_crud (nama, email) VALUES ('$name', '$email')";
    
    error_log("SQL: $sql");
    
    if(mysqli_query($mysqli, $sql)){
        echo "Data berhasil disimpan";
        error_log("Data berhasil disimpan: $name, $email");
    } else {
        $error = mysqli_error($mysqli);
        echo "Error: " . $error;
        error_log("Database error: " . $error);
    }
} else {
    echo "Data tidak valid - field name atau email tidak ditemukan";
    error_log("Data tidak valid - POST data: " . print_r($_POST, true));
}
?>