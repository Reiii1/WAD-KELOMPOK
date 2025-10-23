<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Data V2</title>
    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h2>Form Tambah Data V2</h2>
    <form id="myForm">
        <div>
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" placeholder="Masukkan Nama">
            <span class="error" id="errorName"></span>
        </div><br>
        
        <div>
            <label for="email">Email:</label><br>
            <input type="text" id="email" name="email" placeholder="Masukkan Email">
            <span class="error" id="errorEmail"></span>
        </div><br>
        
        <input type="button" id="submitBtn" value="Submit">
    </form>
    <div id="message"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#submitBtn").click(function() {
                var name = $("#name").val();
                var email = $("#email").val();
                var isValid = true;

                // Reset error messages
                $("#errorName").text("");
                $("#errorEmail").text("");

                // Validasi
                if (name == '') {
                    $("#errorName").text("Nama tidak boleh kosong");
                    isValid = false;
                }
                if (email == '') {
                    $("#errorEmail").text("Email tidak boleh kosong");
                    isValid = false;
                }

                if (isValid) {
                    $.ajax({
                        url: 'simpan_data_v2.php',
                        type: 'POST',
                        data: {
                            name: name,
                            email: email
                        },
                        success: function(response) {
                            $('#message').html('<div class="success">' + response + '</div>');
                            $('#name').val('');
                            $('#email').val('');
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>