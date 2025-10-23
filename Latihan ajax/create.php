<?php
include_once('koneksi.php');

// Buat debug aja
error_log("=== CREATE.PHP DIPANGGIL ===");

if (isset($_POST['name']) && isset($_POST['email'])) {
    $id = isset($_POST['id']) ? trim($_POST['id']) : '';
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // Validasi dulu
    if (empty($name) || empty($email)) {
        echo "Nama dan email harus diisi semua!";
        exit;
    }

    // Cek email bener atau enggak
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Emailnya ga valid nih!";
        exit;
    }

    // Tentukan mau insert baru atau update
    if (!empty($id) && is_numeric($id)) {
        // Mode edit/update
        error_log("Mode: UPDATE data ID " . $id);
        
        // Cek dulu datanya ada apa enggak
        $check_stmt = $mysqli->prepare("SELECT id FROM demo_crud WHERE id = ?");
        $check_stmt->bind_param("i", $id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows === 0) {
            echo "Data ga ketemu!";
            $check_stmt->close();
            exit;
        }
        $check_stmt->close();

        // Update datanya
        $stmt = $mysqli->prepare("UPDATE demo_crud SET nama = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $email, $id);
        
        if ($stmt->execute()) {
            echo "Data berhasil diupdate!";
        } else {
            echo "Error update: " . $stmt->error;
        }
        $stmt->close();
    } else {
        // Mode tambah data baru
        error_log("Mode: INSERT data baru");
        
        $stmt = $mysqli->prepare("INSERT INTO demo_crud (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        
        if ($stmt->execute()) {
            echo "Data berhasil disimpan!";
        } else {
            echo "Error insert: " . $stmt->error;
        }
        $stmt->close();
    }
} else {
    echo "Data name atau email ga ada!";
}
?>