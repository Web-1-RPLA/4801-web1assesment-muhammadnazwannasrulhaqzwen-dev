<!DOCTYPE html>
<html>
<head>
    <title>Buku</title>

    <style>
        body{
            font-family: Arial;
            background:#f1f2f2;
        }

        .container{
            width:80%;
            margin:auto;
            background:white;
            padding:20px;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
        }

        th{
            background:#007bff;
            color:white;
        }

        a{
            text-decoration:none;
        }
    </style>

    <script>
        function confirmDelete(id){
            // isi javascript hapus disini
        }
    </script>
</head>
<body>

<div class="container">
    <p align="left">
        <a href="index.php">Home</a>
    </p>

    <h1 align="left">Data Buku</h1>

    <p align="left">
        <a href="tambahbuku.php">Tambah Buku</a>
    </p>

    <table>
        <tr>
            <th>Id</th>
            <th>Kode Buku</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Tahun Terbit</th>
            <th>Stok</th>
        </tr>
