<?php
include_once('koneksi.php');

// Ambil semua data dari database
$stmt = $mysqli->prepare("SELECT * FROM demo_crud ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Biar aman dari XSS
        $id = htmlspecialchars($row['id']);
        $nama = htmlspecialchars($row['nama']);
        $email = htmlspecialchars($row['email']);
        
        echo "<tr>
                <td>" . $id . "</td>
                <td>" . $nama . "</td>
                <td>" . $email . "</td>
                <td>
                    <button class='editBtn' data-id='" . $id . "' data-name='" . $nama . "' data-email='" . $email . "'>Edit</button>
                    <button class='deleteBtn' data-id='" . $id . "'>Hapus</button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>Belum ada data nih.</td></tr>";
}
$stmt->close();
?>