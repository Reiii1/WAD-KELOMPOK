$(document).ready(function() {
    // Load data pas halaman dibuka
    function loadData() {
        $.ajax({
            url: 'read.php',
            type: 'GET',
            success: function(response) {
                $('#dataDemo').html(response);
                $('#formDemo').hide();
            },
            error: function(xhr, status, error) {
                console.log("Error load data: ", error);
                $('#dataDemo').html('<tr><td colspan="4">Error loading data</td></tr>');
            }
        });
    }

    loadData();

    // Klik tombol tambah
    $(document).on('click', '.addBtn', function() {
        $('#formDemo').show();
        $('#formDemo')[0].reset();
        $('#id').val('');
        $('#errorName').html('');
        $('#errorEmail').html('');
        $('#statusMessage').hide();
    });

    // Klik tombol edit - YANG INI PERLU DIPERHATIKAN
    $(document).on('click', '.editBtn', function() {
        $('#formDemo').show();
        var id = $(this).data('id');
        var nama = $(this).data('name');
        var email = $(this).data('email');
        
        console.log("Edit data - ID:", id, "Nama:", nama, "Email:", email);
        
        // Isi form dengan data yang mau diedit
        $('#id').val(id);
        $('#name').val(nama);
        $('#email').val(email);
        
        $('#errorName').html('');
        $('#errorEmail').html('');
        $('#statusMessage').hide();
    });

    // Submit form
    $('#formDemo').on('submit', function(e) {
        e.preventDefault();
        
        if (validateForm()) {
            var formData = $(this).serialize();
            
            $.ajax({
                url: 'create.php',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.includes('berhasil')) {
                        $('#statusMessage').html(response).addClass('success').show();
                        $('#formDemo')[0].reset();
                        $('#formDemo').hide();
                        loadData();
                    } else {
                        $('#statusMessage').html(response).addClass('error').show();
                    }
                },
                error: function(xhr, status, error) {
                    $('#statusMessage').html('Error: ' + error).addClass('error').show();
                }
            });
        }
    });

    // Klik tombol hapus
    $(document).on('click', '.deleteBtn', function() {
        var id = $(this).data('id');
        if (confirm('Yakin mau hapus data ini?')) {
            $.ajax({
                url: 'delete.php',
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    $('#statusMessage').html(response).show();
                    loadData();
                },
                error: function(xhr, status, error) {
                    $('#statusMessage').html('Error hapus data').show();
                }
            });
        }
    });

    // Validasi form
    function validateForm() {
        let isValid = true;
        let name = $('#name').val().trim();
        let email = $('#email').val().trim();

        $('#errorName').html('');
        $('#errorEmail').html('');

        if (name === "") {
            $('#errorName').html('Nama harus diisi!');
            isValid = false;
        }

        if (email === "") {
            $('#errorEmail').html('Email harus diisi!');
            isValid = false;
        } else if (!isValidEmail(email)) {
            $('#errorEmail').html('Email ga valid!');
            isValid = false;
        }

        return isValid;
    }

    function isValidEmail(email) {
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});