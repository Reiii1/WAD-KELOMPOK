<?php
include_once('koneksi.php');
$sql = mysqli_query($mysqli, "SELECT * FROM demo_crud ORDER BY id DESC");
if (mysqli_num_rows($sql) > 0) {
    while ($row = mysqli_fetch_assoc($sql)) {
        echo "<tr>
        <td>" . $row['id'] . "</td>
        <td>" . $row['nama'] . "</td>
        <td>" . $row['email'] . "</td>
        <td>
            <button class='editBtn' data-id='" . $row['id'] . "' data-name='" . $row['nama'] . "' data-email='" . $row['email'] . "'>Ubah</button>
            <button class='deleteBtn' data-id='" . $row['id'] . "'>Hapus</button>
        </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4'>Belum ada data.</td></tr>";
}
?>