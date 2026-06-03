<?php
session_start();


include 'koneksi.php';

/* TOTAL DATA */

$siswa = mysqli_query($conn,
"SELECT * FROM tabel_pendaftaran");

$total_siswa = mysqli_num_rows($siswa);

$keyword = "";

if(isset($_GET['cari'])){
    $keyword = $_GET['cari'];

    $siswa = mysqli_query($conn,
    "SELECT * FROM tabel_pendaftaran
     WHERE nama_lengkap LIKE '%$keyword%'");
} else {
    $siswa = mysqli_query($conn,
    "SELECT * FROM tabel_pendaftaran");
}

$total_siswa = mysqli_num_rows($siswa);


?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard PPDB</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <h2>PPDB ONLINE</h2>
    </div>

    <ul>
        <li>
            <a href="index.php">
                <i class="fa fa-home"></i>
                Home
            </a>
        </li>

        <li>
            <a href="dashboard.php">
                <i class="fa fa-computer"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="tambah_user.php">
                <i class="fa fa-user-plus"></i>
                Tambah Siswa
            </a>
        </li>

        <li>
            <a href="laporan.php">
                <i class="fa fa-file"></i>
                Laporan
            </a>
        </li>

        <li>
            <a href="logout.php">
                <i class="fa fa-sign-out-alt"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <h1>Dashboard PPDB</h1>

        <div class="admin">
            <a href="tabel_user.php"></a>

            <i class="fa fa-user-circle"></i>

            Admin

        </div>

    </div>

    <!-- CARDS -->

    <div class="cards">

        <div class="card">

            <i class="fa fa-users"></i>

            <h2>
                <?= $total_siswa ?>
            </h2>

            <p>Total Pendaftar</p>

        </div>

        <div class="card">

            <i class="fa fa-school"></i>

            <h2>38</h2>

            <p>Total Kelas</p>

        </div>

        <div class="card">

            <i class="fa fa-check-circle"></i>

            <h2>85%</h2>

            <p>Lulus Seleksi</p>

        </div>

        <div class="card">

            <i class="fa fa-user-graduate"></i>

            <h2>2026</h2>

            <p>Tahun Ajaran</p>

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-box">

        <div class="table-header">

            <h2>Data Pendaftar</h2>

        </div>
        <form method="GET" style="margin-bottom:20px;">
            <input
                type="text"
                name="cari"
                placeholder="Cari nama siswa..."
                value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>"
            >

            <button type="submit" class="btn">
                Cari
            </button>

            <a href="dashboard.php" class="btn">
                Reset
            </a>
        </form>

        <table>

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
                <?php while($row = mysqli_fetch_assoc($siswa)) { ?>

                <tr>

                <td><?= $row['id'] ?></td> 
                <td><?= $row['no_pendaftaran'] ?></td> 
                <td><?= $row['nama_lengkap'] ?></td> 
                <td><?= $row['jenis_kelamin'] ?></td> 
                <td><?= $row['asal_sekolah'] ?></td> 
                <td><?= $row['jurusan_pilihan'] ?></td> 
                <td><?= $row['no_telpon'] ?></td>

                <td> 
                    <a href="edit.php?id=<?= $row['id'] ?>" class="edit"> Edit </a>
                    <br><br> 
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="hapus"> Hapus </a> 
                </td>
    

            </tr>
            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
