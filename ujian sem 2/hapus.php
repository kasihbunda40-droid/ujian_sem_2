<?php
include 'koneksi.php';
$id = $_GET ['id'];

mysqli_query($conn,"DELETE FROM tabel_pendaftaran WHERE id= '$id'");
header("Location:tabel_pendaftaran.php");
?>