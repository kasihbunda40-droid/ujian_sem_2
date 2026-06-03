<?php
    session_start();

    if(!isset($_SESSION['user'])){
        header("location:login.php");
        exit;
    }
?>
<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tabungan</title>
    
</head>
<body>
    <h1>Data Keuwangan</h1>
    <a href="user_tambah.php">Tambah Data</a>
    <table border="1" cellpadding="10">
        <tr>
            <th>Id</th>
            <th>Nama</th>
            <th>Pemasukan</th>
            <th>Pengeluaran</th>
            <th>Total</th>
            <th>password</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = mysqli_query($conn, "SELECT * FROM data_tabungan");
        while ($item = mysqli_fetch_array($data)){
          ?>
          <tr>
            <td><?=$item['id'];?></td>
            <td><?=$item['nama'];?></td>
            <td><?=$item['pemasukan'];?></td>
            <td><?=$item['pengeluaran'];?></td>
            <td><?=$item['total'];?></td>
            <td><?=$item['password'];?></td>
            <td>
            <a href="user_edit.php?id=<?=$item['id'];?>">Edit</a>
            <a href="user_hapus.php?id=<?=$item['id'];?>">Hapus</a>
            </td>
          </tr>
          <?php
        }
        ?>

       
    </table>
</body>
</html>