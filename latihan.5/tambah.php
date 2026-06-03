
<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <div class="logo">Data Siswa</div>

    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="data_user.php">Siswa</a></li>
        <li><a href="tambah.php">Tambah</a></li>
        <li><a href="data_tamu.php">Guru</a></li>
        <li><a href="tambah_tamu.php">Tambah</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
    <div class="container">
    <h1 style="color:black">Tambah Data</h1>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama">
        <input type="alamat" name="alamat" placeholder="Alamat">
        <input type="text" name="kelas" placeholder="Kelas">
        <input type="email" name="email" placeholder="email">
        <input type="password" name="password" placeholder="password">
        <button type="submit" name="simpan">Simpan</button>
    </form>
    </div>
</body>
</html>
<?PHP
if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO data_siswa (nama,alamat,kelas,`password`) VALUES (
    '$_POST[nama]',
    '$_POST[alamat]',
    '$_POST[kelas]',
    '$_POST[email]',
    '$_POST[password]'
    )");
    header("Location:data_user.php");
}
?>
