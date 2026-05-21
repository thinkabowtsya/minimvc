<?php
require_once BASE_PATH . '/app/helpers/url_helper.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD User</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        th {
            background: #f2f2f2;
        }

        input {
            padding: 7px;
            width: 250px;
            margin-bottom: 8px;
        }

        button {
            padding: 7px 12px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>CRUD User</h2>

<div id="formArea">
    <?php require __DIR__ . '/form.php'; ?>
</div>

<hr>

<div id="tableArea">
    <?php require __DIR__ . '/table.php'; ?>
</div>

<script>
function resetForm() {
    $('#id').val('');
    $('#nama').val('');
    $('#email').val('');
    $('#no_hp').val('');
    $('#btnSave').text('Simpan');
}

function loadTable() {
    $.ajax({
        url: 'user/table',
        type: 'GET',
        success: function(html) {
            $('#tableArea').html(html);
        }
    });
}

function editData(id) {
    $.ajax({
        url: 'user/form',
        type: 'GET',
        data: { id: id },
        success: function(html) {
            $('#formArea').html(html);
        }
    });
}

function deleteData(id) {
    if (!confirm('Yakin ingin menghapus data ini?')) {
        return;
    }

    $.ajax({
        url: 'user/delete',
        type: 'POST',
        dataType: 'json',
        data: { id: id },
        success: function(res) {
            alert(res.message);
            loadTable();
            resetForm();
        }
    });
}

$(document).on('submit', '#formUser', function(e) {
    e.preventDefault();

    $.ajax({
        url: 'user/save',
        type: 'POST',
        dataType: 'json',
        data: $(this).serialize(),
        success: function(res) {
            alert(res.message);
            loadTable();
            resetForm();
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});
</script>

</body>
</html>