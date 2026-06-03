<?Php 
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM data_siswa WHERE id='$id'");
$item = mysqli_fetch_array($data);
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h2 >Edit Data</h2>
    <form method="POST">
        <input type="text" name="nama" value="<?= $item['nama']; ?>">
        <input type="text" name="alamat" value="<?= $item['alamat']; ?>">
        <input type="text" name="kejuruan" value="<?= $item['kejuruan']; ?>">
        <button type="submit" name="update">Update</button>
    </form>
</div>
    
</body>
</html>

<?php
if(isset ($_POST['update'])){
    mysqli_query($conn, "UPDATE data_siswa SET
    nama='$_POST[nama]',
    alamat='$_POST[alamat]',
    kejuruan='$_POST[kejuruan]'
    WHERE id='$id'
    
    ");
    header("Location:index.php");
    }
    ?>