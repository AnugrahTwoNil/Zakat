<?php 
$host = "localhost";
$username = "root";
$pass = "";
$db = "db_zakat";

$koneksi = mysqli_connect($host, $username, $pass, $db);
if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

?>