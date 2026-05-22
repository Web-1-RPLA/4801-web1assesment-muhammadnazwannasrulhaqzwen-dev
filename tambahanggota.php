<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota Baru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        form {
            max-width: 400px;
            margin: 100 auto;
        }
        input[type="text"], input[type="email"], textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 9px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <left><h2>Tambah Anggota Baru</h2></left>
    <form action="proses.php" method="post">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama" required>

        <label for="nim_nip">NIM/NIP</label>
        <input type="text" id="angka" name="angka" required>

        <label for="jurusan_prodi">Jurusan/Prodi</label>
        <input type="text" id="prodi" name="prodi" required>

        <label for="no_telepon">No Telepon</label>
        <input type="text" id="nomer" name="nomer" required>

        <input type="submit" value="Simpan Data">
    </form>
</body>
</html>
