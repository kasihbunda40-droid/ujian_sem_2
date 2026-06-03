
<?php 
include 'koneksi.php';
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data user</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
    <h1>Data user</h1><br>
    <a href="dashboard.php">dasboard</a>
    <table border ="1" cellpadding="10">
        <tr>
            <th>Id</th>
            <th>Username</th>
            <th>Nama</th>
            <th>Password</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = mysqli_query($conn,"SELECT * FROM tabel_user");
        while($item = mysqli_fetch_array($data)){
        ?> 
        <tr>
            <td><?=$item['id'];?></td>
            <td><?=$item['username'];?></td>
            <td><?=$item['nama'];?></td>
            <td><?=$item['password'];?></td>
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