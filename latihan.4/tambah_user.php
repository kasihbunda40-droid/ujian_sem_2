<?php
    include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
</head>
<body>
    <h1>Tambah Data</h1>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama">
        <input type="text" name="pemasukan"placeholder="Pemasukan">
        <input type="text" name="pengeluaran"placeholder="Pengeluaran">
        <input type="text" name="total"placeholder="Total">
        <input type="password" name="password"placeholder="password">
        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>
<?php
if(isset($_POST ['simpan'])){
    mysqli_query($conn,"INSERT INTO data_tabungan (nama,pemasukan,pengeluaran,total,user_password) VALUES(
    '$_POST[nama]',
    '$_POST[pemasukan]',
    '$_POST[pengeluaran]',
    '$_POST[total]',
    '$_POST[password]'
    )");
    header("Location:index.php");
}
?>
