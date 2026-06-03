<?Php include 'koneksi.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Siswa SMK Riyadhul Ulum Ujungbatu</h1>
    <a href="tambahan.php">Tambah Data</a>
    <table border="1" cellpading="10">
    <tr>
        <th>Id</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Kejuruan</th>
        <th>Aksi</th>
    </tr>
    <?php
        $data = mysqli_query($conn,"SELECT * FROM data_siswa");
        while($item = mysqli_fetch_array($data)){
    ?>

    <tr>
        <td><?=$item['id'];?></td>
        <td><?=$item['nama'];?></td>
        <td><?=$item['alamat'];?></td>
        <td><?=$item['kejuruan'];?></td>
        <td>
            <a href="edit.php?id=<?= $item['id']; ?>">Edit</a>
            <a href="hapus.php?id=<?=$item['id'];?>">Hapus</a>
        </td>
    </tr>
    <?php
        }
    ?>
    </table>
</body>
</html>
