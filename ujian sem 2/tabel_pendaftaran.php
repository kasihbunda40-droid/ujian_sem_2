
<?php 
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data pendaftaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
    <h1>Data pendaftaran</h1><br>
    <a href="tambah.php">tambah</a>
    <table border ="1" cellpadding="10">
        <tr>
            <th>Id</th>
            <th>No Pendaftaran</th>
            <th>Nama Lengkap</th>
            <th>Jenis Kelamin</th>
            <th>Asal Sekolah</th>
            <th>Jurusan Pilihan</th>
            <th>No Telpon</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = mysqli_query($conn,"SELECT * FROM tabel_pendaftaran");
        while($item = mysqli_fetch_array($data)){
        ?> 
        <tr>
            <td><?=$item['id'];?></td>
            <td><?=$item['no_pendaftaran'];?></td>
            <td><?=$item['nama_lengkap'];?></td>
            <td><?=$item['jenis_kelamin'];?></td>
            <td><?=$item['asal_sekolah'];?></td>
            <td><?=$item['jurusan_pilihan'];?></td>
            <td><?=$item['no_telpon'];?></td>
            <td>
                <a href="edit.php?id=<?=$item['id'];?>">edit</a>
                <a href="hapus.php?id=<?=$item['id'];?>">hapus</a>
            </td>
        </tr> 
        <?php  
        }
        ?>
    </table>
   </div>
</body>
</html>