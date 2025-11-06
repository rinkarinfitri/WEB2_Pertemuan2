<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dbphp";
$koneksi = mysqli_connect($host, $user, $pass, $db);
if ($koneksi == false) {
    die("koneksi Gagal");
}

//input data ke database
$sql = "insert into tbphp (nama, pesan) values ('kariinn','posisi')";
mysqli_query($koneksi, $sql);
?>