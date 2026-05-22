<?php
require_once "koneksi.php";

if (!isset($_POST['nama']) ) {
    echo "<p>Judul tidak boleh kosong. </p>";
    exit();

}
if (!isset($_POST['angka'])) {
    echo "<p>NIM tidak boleh kosong. </p>";
    exit();
}
if (!isset($_POST['prodi'])) {
    echo "<p>Jurusan tidak boleh kosong. </p>";
    exit();
}
if (!isset($_POST['nomer'])) {
    echo "<p>No tidak boleh kosong. </p>";
    exit();
}

$sql = "INSERT INTO library (nama, nim_nip, jurusan_prodi, no_telepon) VALUES ('$_POST[nama]', '$_POST[nim_nip], 'NOW())";
if (mysqli_query($conn, $sql)) {
    header ("refresh:3;url=anggota.php");
    echo "<p>Data berhasil disimpan. </p>";
}
else {
    echo "<p>Ups, data gagal disimpan : (</p>";
}
?>