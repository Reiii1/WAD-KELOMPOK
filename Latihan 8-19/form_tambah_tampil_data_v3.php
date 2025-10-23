<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form menggunakan Ajax PHP</title>
    <style>
        table { border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Form Tambah Data</h2>
    <form id="myForm">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" placeholder="Masukkan Nama"><br><br>
        
        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email" placeholder="Masukkan Email"><br><br>
        
        <input type="button" id="submitBtn" value="Submit">
    </form>
    <div id="message"></div>
    
    <h2>Menampilkan Data</h2>
    <div id="tampilData">
        <!-- Tempat untuk menampilkan data -->
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fungsi untuk menampilkan data pengguna
            function loadData() {
                $.ajax({
                    url: 'tampil_data_v3.php',
                    type: 'GET',
                    success: function(response) {
                        $('#tampilData').html(response);
                    }
                });
            }

            // Tampilkan data pengguna saat halaman di-load
            loadData();

            $("#submitBtn").click(function() {
                var name = $("#name").val();
                var email = $("#email").val();
                var errorMessage = "";

                //Pemeriksaan apabila field masih kosong
                if (name == '') {
                    errorMessage += 'Nama tidak boleh kosong.<br>';
                }

                //Pemeriksaan apabila field masih kosong
                if (email == '') {
                    errorMessage += 'Email tidak boleh kosong.<br>';
                }

                if (errorMessage != '') {
                    $('#message').html('<div style="color: red;">' + errorMessage + '</div>');
                } else {
                    $.ajax({
                        url: 'simpan_data.php',
                        type: 'POST',
                        data: {
                            name: name,
                            email: email
                        },
                        success: function(response) {
                            $('#message').html(response);
                            $('#name').val(''); // Kosongkan input nama
                            $('#email').val(''); // Kosongkan input email
                            loadData(); // Refresh daftar pengguna
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>