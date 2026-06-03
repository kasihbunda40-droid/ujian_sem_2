<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM tabel_user WHERE id='$id'");
$item = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $username = $_POST['username'];
    $nama = $_POST['nama'];
    $password = $_POST['password'];
    

    $query = mysqli_query($conn,"UPDATE tabel_user SET
        username='$username',
        nama='$nama',
        `password`='$password'
        WHERE id='$id'
    ");

    if(!$query){
        die(mysqli_error($conn));
    }

    header("Location:tabel_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit 🍵</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>Edit</h1>

    <form method="POST">

        <input type="text" 
        name="username" 
        value="<?=$item['Username'];?>">

        <input type="text" 
        name="nama" 
        value="<?=$item['Nama'];?>">

        <input type="text" 
        name="password" 
        value="<?=$item['Password'];?>">

        <button type="submit" name="update">Update</button>

    </form>

</div>

</body>
</html>