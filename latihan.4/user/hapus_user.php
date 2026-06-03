<?php
include '../koneksi.php';
$id = $_GET ['id'];

mysqli_query($conn,"DELETE FROM data_tabungan WHERE id='$id'");
header("Location:index.php");
?>