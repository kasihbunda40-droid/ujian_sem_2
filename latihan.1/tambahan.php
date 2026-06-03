<?Php include 'koneksi.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h2>Tambah Data</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama">
        <input type="text" name="alamat" placeholder="Alamat">
        <input type="text" name="kejuruan" placeholder="Kejuruan">
        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>

</body>
</html>
<?php 
if(isset($_POST['simpan'])){
    mysqli_query($conn, "INSERT INTO data_siswa (nama,alamat,kejuruan) VALUES(
    '$_POST[nama]',
    '$_POST[alamat]',
    '$_POST[kejuruan]'
    )");
    header("Location:index.php");
}
?>
