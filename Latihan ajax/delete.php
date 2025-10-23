<?php
include_once('koneksi.php');
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    
    // Cek ID-nya beneran angka apa enggak
    if (!is_numeric($id)) {
        echo "ID-nya ga valid!";
        exit;
    }
    
    // Hapus data dari database
    $stmt = $mysqli->prepare("DELETE FROM demo_crud WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "Data berhasil dihapus!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "Data ga valid!";
}
?>