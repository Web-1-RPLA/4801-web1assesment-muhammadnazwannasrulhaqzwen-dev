<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaann</title>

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

    <h1 align="left">Data Anggota</h1>

    <p align="left">
        <a href="tambahanggota.php">Tambah Anggota</a>
    </p>

    <table>
        <tr>
            <th>Id</th>
            <th>Nama</th>
            <th>NIM/NIP</th>
            <th>Jurusan/Prodi</th>
            <th>No Telepon</th>
        </tr>

         <?php
        require_once "koneksi.php";

        $sql = "SELECT * FROM anggota";
        $query = mysqli_query($conn, $sql);

        $no = 1;

        while($data = mysqli_fetch_array($query)) {
        ?>
        
        <tr>
            <td><?php echo $no++; ?></td>

            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['nim_nip']; ?></td>
            <td><?php echo $data['jurusan_prodi']; ?></td>
            <td><?php echo $data['no_telepon']; ?></td>
           
        </tr>

        <?php
        }
        ?>

     </table>
</div>

</body>
</html>
         