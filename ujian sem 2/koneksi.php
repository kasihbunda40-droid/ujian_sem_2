<?php
$conn = mysqli_connect("localhost","root","","db_ppdb");

if (!$conn){
    die("koneksi gagal:" . mysqli_connect_error());
}
?>