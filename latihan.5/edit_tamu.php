<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM data_tamu WHERE id = '$id'");
$item = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <div class="logo">Data Guru</div>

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
    <h1 style="color:black">Edit Data</h1>
    <form method="POST">
        <input type="text" name="nama" value="<?=$item['nama'];?>">
        <input type="text" name="alamat" value="<?=$item['alamat'];?>">
        <input type="email" name="email" value="<?=$item['email'];?>">
        <button type="submit" name="update">Update</button>
    </form>
</div>
</body>
</html>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE data_tamu SET
        nama='$_POST[nama]',
        alamat='$_POST[alamat]',
        email='$_POST[email]'
        WHERE id='$id'
    ");
    header("Location: data_tamu.php");
}
?>