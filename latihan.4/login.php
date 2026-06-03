<?php
include '../koneksi.php';
session_start();

if($_POST){
    $nama = $_POST['nama'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = mysqli_query($conn, "SELECT * FROM data_tabungan WHERE nama='$nama'");
    
    if(!$query){
        die(mysqli_error($conn));
    }

    $user = mysqli_fetch_assoc($query);
    
    if ($user){
        if (password_verify($password, $user['user_password'])) {
            $_SESSION['user']= $user['nama'];
            $_SESSION['id']= $user['id'];

            header("Location:index.php");
            exit;
        } else {
            echo "Password Salah!";
        }
    } else {
        echo "Nama Tidak Ditemukan";
    }
}
?>