<?php
    session_start();

    if(!isset($_SESSION['user'])){
        header("location:login.php");
        exit;
    }
?>
<?php
include '../koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM data_tabungan WHERE id = '$id'");
$item = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
    <h1>Edit Data</h1>
    <form method="post">
        <input type="text" name="nama" value="<?=$item ['nama'];?>">
        <input type="text" name="pemasukan" value="<?=$item ['pemasukan'];?>">
        <input type="text" name="pengeluaran" value="<?=$item['pengeluaran'];?>">
        <input type="text" name="total" value="<?=$item['total'];?>">
        <input type="password" name="password" value="<?=$item['password'];?>">
        <button type="submit" name="update">Update</button>
        
    </form>
</body>
</html>
<?php
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE data_tabungan SET
    nama='$_POST[nama]',
    pemasukan='$_POST[pemasukan]',
    pengeluaran='$_POST[pengeluaran]',
    total='$_POST[total]',
    `password`='$_POST[password]'
    WHERE id='$id'
    ");
    header("Location:index.php");

}

?>