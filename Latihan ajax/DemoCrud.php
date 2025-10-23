<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Sederhana pake AJAX</title>
    <style>
        /* Style dasar css*/
        .error { 
            color: red; 
            font-size: 12px; 
        }
        .success { 
            background-color: #d4edda; 
            color: #155724; 
            padding: 10px; 
            margin: 10px 0; 
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
        .error-message { 
            background-color: #f8d7da; 
            color: #721c24; 
            padding: 10px; 
            margin: 10px 0; 
            border: 1px solid #f5c6cb;
            border-radius: 4px;
        }
        table { 
            border-collapse: collapse; 
            width: 100%; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
        }
        th { 
            background-color: #f2f2f2; 
        }
        button { 
            padding: 5px 10px; 
            margin: 2px; 
            cursor: pointer; 
        }
        .addBtn { 
            background-color: #4CAF50; 
            color: white; 
            border: none; 
            padding: 10px 15px; 
        }
        .editBtn { 
            background-color: #008CBA; 
            color: white; 
            border: none; 
        }
        .deleteBtn { 
            background-color: #f44336; 
            color: white; 
            border: none; 
        }
        #formDemo { 
            margin-bottom: 20px; 
            padding: 15px; 
            border: 1px solid #ddd; 
            background-color: #f9f9f9; 
        }
        input[type="text"] { 
            padding: 8px; 
            margin: 5px 0; 
            width: 300px; 
        }
    </style>
</head>
<body>
    <h2>Demo CRUD Sederhana</h2>
    
    <!-- Form buat nambahin/edit data -->
    <form id="formDemo" style="display: none;">
        <input type="hidden" id="id" name="id" value="">
        
        <label for="name">Nama:</label><br>
        <input type="text" id="name" name="name" placeholder="Masukkan nama">
        <span class="error" id="errorName"></span><br><br>
        
        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email" placeholder="Masukkan email">
        <span class="error" id="errorEmail"></span><br><br>
        
        <button type="submit">Simpan</button>
        <button type="button" id="cancelBtn">Batal</button>
    </form>

    <!-- Tombol buat nambah data -->
    <button class="addBtn">Tambah Data Baru</button>

    <!-- Tabel buat nampilin data -->
    <br><br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="dataDemo">
            <!-- Data bakal dimuat lewat AJAX di sini -->
        </tbody>
    </table>

    <!-- Tempat nampilin pesan sukses/error -->
    <div id="statusMessage"></div>

    <!-- Pake jQuery biar gampang -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="validate.js"></script>
</body>
</html>