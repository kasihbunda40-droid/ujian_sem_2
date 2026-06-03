<?php
    $conn = mysqli_connect("localhost","root","","data_keuwangan");

    if (!$conn){
        die("koneksi gagal :". mysqli_connect_error());
}
?>