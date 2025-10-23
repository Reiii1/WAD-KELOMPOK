<?php
include_once("koneksi.php");

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $kelompok = $_POST['kelompok'];
    $nama = $_POST['nama_lengkap'];
    $nim = $_POST['nim'];
    $kontak = $_POST['nomor_kontak'];
    $email = $_POST['email'];
    $prodi = $_POST['program_studi'];

    $query = "UPDATE tbl_mahasiswa SET 
                kelompok='$kelompok', 
                nama_lengkap='$nama', 
                nim='$nim', 
                nomor_kontak='$kontak', 
                email='$email', 
                program_studi='$prodi' 
              WHERE id=$id";
              
    $result = mysqli_query($mysqli, $query);

    header("Location: tampil.php");
}

$id = $_GET['id'];

$query_select = "SELECT * FROM tbl_mahasiswa WHERE id=$id";
$result_select = mysqli_query($mysqli, $query_select);

$data = mysqli_fetch_assoc($result_select);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Mahasiswa</title>
</head>
<body>

<h2>Ubah Data Mahasiswa</h2>
<a href="tampil.php">Kembali ke Tampil Data</a><br/><br/>

<form name="form_ubah" method="post" action="ubah.php">
    <table border="0">
        <tr>
            <td>Kelompok</td>
            <td><input type="text" name="kelompok" value="<?php echo $data['kelompok']; ?>" required></td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td><input type="text" name="nama_lengkap" value="<?php echo $data['nama_lengkap']; ?>" required></td>
        </tr>
        <tr>
            <td>NIM</td>
            <td><input type="text" name="nim" value="<?php echo $data['nim']; ?>" required></td>
        </tr>
        <tr>
            <td>Nomor Kontak</td>
            <td><input type="text" name="nomor_kontak" value="<?php echo $data['nomor_kontak']; ?>" required></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><input type="email" name="email" value="<?php echo $data['email']; ?>" required></td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td><input type="text" name="program_studi" value="<?php echo $data['program_studi']; ?>" required></td>
        </tr>
        <tr>
            <td><input type="hidden" name="id" value="<?php echo $data['id']; ?>"></td>
            <td><input type="submit" name="update" value="Ubah Data"></td>
        </tr>
    </table>
</form>

</body>
</html>