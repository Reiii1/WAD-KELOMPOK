<?php
include_once('koneksi.php');

// Debug
error_log("Create.php diakses dengan data: " . print_r($_POST, true));

if (isset($_POST['name']) && isset($_POST['email'])) {
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $name = mysqli_real_escape_string($mysqli, $_POST['name']);
    $email = mysqli_real_escape_string($mysqli, $_POST['email']);

    if(!empty($id)){
        // Update data existing
        $stmt = mysqli_prepare($mysqli, "UPDATE demo_crud SET nama = ?, email = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $name, $email, $id);
        
        if(mysqli_stmt_execute($stmt)){
            echo "Data berhasil diupdate";
        } else {
            echo "Error: Gagal update data";
        }
        mysqli_stmt_close($stmt);
    } else {
        // Insert data baru
        $stmt = mysqli_prepare($mysqli, "INSERT INTO demo_crud (nama, email) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $name, $email);
        
        if(mysqli_stmt_execute($stmt)){
            echo "Data berhasil disimpan";
        } else {
            echo "Error: Gagal menyimpan data";
        }
        mysqli_stmt_close($stmt);
    }
} else {
    echo "Data tidak valid - field name dan email diperlukan";
}
?>