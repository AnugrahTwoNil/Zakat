<?php 
include "config.php";

$id = $_GET["id"];

mysqli_query($koneksi, "DELETE FROM tbl_zakat WHERE id_zakat = '$id'");

header("location:../admin.php");
exit();


?>