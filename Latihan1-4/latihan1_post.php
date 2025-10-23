<!DOCTYPE html>
<html>
<head>
    <title>Form Method POST</title>
</head>
<body>
    <h2>Form dengan Method POST</h2>
    <form action="demo_latihan1_post.php" method="POST">
        <p>
            <label>Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" placeholder="Masukkan Nama Lengkap" />
        </p>
        <p>
            <label>NIM:</label>
            <input type="number" name="nim" placeholder="Masukkan NIM" />
        </p>
        <p>
            <input type="submit" name="submit" value="Kirim POST" />
        </p>
    </form>
</body>
</html>