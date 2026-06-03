<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM tabel_pendaftaran WHERE id='$id'");
$item = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $no_pendaftaran = $_POST['no_pendaftaran'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $jurusan_pilihan = $_POST['jurusan_pilihan'];
    $no_telpon = $_POST['no_telpon'];


    $query = mysqli_query($conn,"UPDATE tabel_pendaftaran SET
        no_pendaftaran='$no_pendaftaran',
        nama_lengkap='$nama_lengkap',
        jenis_kelamin='$jenis_kelamin',
        asal_sekolah='$asal_sekolah',
        jurusan_pilihan='$jurusan_pilihan',
        no_telpon='$no_telpon'
        WHERE id='$id'
    ");

    if(!$query){
        die(mysqli_error($conn));
    }

    header("Location:tabel_pendaftaran.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
<div class="container">

    <h1>Edit</h1>

    <form method="POST">

        <input type="text" 
        name="no_pendaftaran" 
        value="<?=$item['no_pendaftaran'];?>">

        <input type="text" 
        name="nama_lengkap" 
        value="<?=$item['nama_lengkap'];?>">

        <input type="text" 
        name="jenis_kelamin" 
        value="<?=$item['jenis_kelamin'];?>">

        <input type="text" 
        name="asal_sekolah" 
        value="<?=$item['asal_sekolah'];?>">

        <input type="text" 
        name="jurusan_pilihan" 
        value="<?=$item['jurusan_pilihan'];?>">

        <input type="text" 
        name="no_telpon" 
        value="<?=$item['no_telpon'];?>">

        <button type="submit" name="update">Update</button>

    </form>

</div>

</body>
</html>