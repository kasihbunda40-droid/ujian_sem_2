<?php
include 'koneksi.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="container">
    <h1>Tambah</h1>
    <form method="POST">
        <input type="text" name="no_pendaftaran" placeholder="No Pendaftaran" required>
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="text" name="jenis_kelamin" placeholder="Jenis Kelamin" required>
        <input type="text" name="asal_sekolah" placeholder="Asal Sekolah" required>
        <input type="text" name="jurusan_pilihan" placeholder="Jurusan Pilihan" required>
        <input type="text" name="no_telpon" placeholder="No Telpon" required>
        <button type="submit" name="simpan">simpan</button>
    </form>
    </div>
</body>
</html>
<?php
if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO tabel_pendaftaran (no_pendaftaran,nama_lengkap,jenis_kelamin,asal_sekolah,jurusan_pilihan,no_telpon) VALUES(
    '$_POST[no_pendaftaran]',
    '$_POST[nama_lengkap]',
    '$_POST[jenis_kelamin]',
    '$_POST[asal_sekolah]',
    '$_POST[jurusan_pilihan]',
    '$_POST[no_telpon]'
    )");
    header("Location:dashboard.php");
}
?>