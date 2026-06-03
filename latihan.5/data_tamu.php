
<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>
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

    <h1 style=>Data pengguna</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>Id</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    <?php
    $data = mysqli_query($conn,"SELECT * FROM data_tamu");
    while($item = mysqli_fetch_array($data)){
     ?> 
     <tr>
       <td><?=$item['id'];?></td> 
       <td><?=$item['nama'];?></td>
       <td><?=$item['alamat'];?></td>
       <td><?=$item['email'];?></td>
       <td>
        <a href="edit_tamu.php?id=<?=$item['id'];?>">Edit Data</a>
        <a href="hapus_tamu.php?id=<?=$item['id'];?>">Hapus Data</a>
       </td>
     </tr>  
     <?php
    } 
    ?>
    </table>

    
</body>
</html>