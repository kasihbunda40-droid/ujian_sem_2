<?php
    include 'koneksi.php';
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
     <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="container">
    <h1 style="color:black">Login</h1>
    <form method="POST">
        <input type="text"name="nama"placeholder="nama">
        <input type="password"name="password"placeholder="password">
        <button type="submit">Login</button>
    </form>
</div>
    
</body>
</html>
<?php
if($_POST){
    $nama = $_POST['nama']?? '';
    $password = $_POST['password']?? '';

    $query = mysqli_query($conn, "SELECT * FROM tabel_user WHERE nama='$nama'");
    $user = mysqli_fetch_assoc($query);
    
    if ($user){
        if ($password == $user['password']){
            $_SESSION['user']= $user['nama'];
            $_SESSION['id']= $user['id'];

            header("Location:dashboard.php");
            exit;
        } else {
            echo "Password Salah!";
        }
    } else {
        echo "Nama Tidak Ditemukan";
    }

}
?>