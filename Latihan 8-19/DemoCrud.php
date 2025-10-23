<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD dengan AJAX dan Validasi Form</title>
    <style>
        .error { color: red; font-size: 12px; }
        table { border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        #formDemo { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; display: none; }
        .addBtn { margin-bottom: 10px; padding: 8px 15px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button { padding: 5px 10px; margin: 2px; cursor: pointer; }
        #statusMessage { padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h2>Demo CRUD</h2>
    
    <!-- Form untuk menambah/edit produk -->
    <form id="formDemo">
        <input type="hidden" id="id" name="id">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Masukkan Nama"><br>
        <span class="error" id="errorName"></span><br>
        
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" placeholder="Masukkan Email"><br>
        <span class="error" id="errorEmail"></span><br>
        
        <button type="submit">Simpan</button>
    </form>

    <!-- Tabel untuk menampilkan data produk -->
    <br><br>
    <button class='addBtn'>Tambah</button>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="dataDemo">
            <!-- Data produk akan ditampilkan di sini melalui AJAX -->
        </tbody>
    </table>

    <!-- Div untuk menampilkan pesan status -->
    <div id="statusMessage"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="validate.js"></script>
</body>
</html>