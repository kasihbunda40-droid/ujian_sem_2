<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tabel_pendaftaran");
$row = mysqli_fetch_assoc($query);
$total_siswa = $row['total'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran PPDB</title>

    <link rel="stylesheet" href="style3.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>
    <!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">
        <img src="gambar.png" alt="">
        <span>SMK ALASKA</span>
    </div>

    <ul class="nav-links">
        <li><a href="#beranda">Beranda</a></li>
        <li><a href="#profil">Profil</a></li>
        <li><a href="#galeri">Galeri</a></li>
        <li><a href="#form-daftar">Pendaftaran</a></li>
        <li><a href="login.php">Admin</a></li>
    </ul>
    
</nav>
<h1 id="beranda">

<h1>
    <img src="gambar.png" alt="">
    PPDB ONLINE
</h1>


<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h1>PPDB ONLINE 2026</h1>

        <div class="admin">
            <a href="login.php">
                <i class="fa fa-user-circle"></i>
                 Admin
            </a>
        </div>
    

    </div>
    <!-- BOX -->
    <div class="box" id="profil">
        <h2>SMK ALASKA</h2> 
        <p> SMK ALASKA merupakan sekolah menengah kejuruan yang berfokus pada pembentukan siswa yang unggul, disiplin, kreatif, dan siap menghadapi dunia kerja maupun pendidikan lanjutan. Dengan sistem pembelajaran modern dan berbasis teknologi, SMK ALASKA hadir sebagai sekolah yang mampu menciptakan generasi muda yang berkualitas, berprestasi, dan memiliki kemampuan sesuai perkembangan zaman. </p>
        <p> SMK ALASKA selalu mengutamakan pendidikan karakter, kedisiplinan, serta keterampilan praktik agar setiap siswa tidak hanya unggul dalam teori tetapi juga mampu menerapkannya di dunia kerja nyata. Sekolah ini memiliki lingkungan belajar yang nyaman, aman, bersih, dan mendukung proses pembelajaran siswa setiap harinya. </p>
        <p> Dengan dukungan tenaga pengajar profesional dan fasilitas yang lengkap, SMK ALASKA terus berkomitmen memberikan pendidikan terbaik untuk menciptakan lulusan yang siap bekerja, siap berwirausaha, dan siap melanjutkan pendidikan ke jenjang yang lebih tinggi. </p>
        <h3>Visi</h3>
          <p> “Mewujudkan generasi yang cerdas, terampil, mandiri, berkarakter, dan siap bersaing di era modern.” </p> 
          <br>
        <h3>Misi</h3>
            <ul> 
                <li>Menyelenggarakan pendidikan berkualitas.</li> 
                <li>Mengembangkan keterampilan siswa.</li> 
                <li>Membentuk siswa yang disiplin dan mandiri.</li>
                <li>Meningkatkan kreativitas dan inovasi.</li> 
                <li>Menyiapkan lulusan siap kerja.</li>
            </ul> 
            <br>
        <h3>Program Keahlian</h3> 
            <ul> 
                <h4><li>Rekayasa Perangkat Lunak (RPL)</li></h4>
                    <p>Jurusan RPL (Rekayasa Perangkat Lunak) adalah program keahlian yang fokus pada pengembangan dan perancangan sistem perangkat lunak.
                       Jurusan ini mencakup pembuatan hingga pemeliharaan aplikasi berbasis web, mobile, dan desktop. Inti pembelajarannya berpusat pada tiga aspek utama: pemrograman (coding), desain, dan algoritma.
                    </p>
                
                <br>
                <h4><li>Teknik Komputer dan Jaringan (TKJ)</li></h4>
                    <p>TKJ (Teknik Komputer dan Jaringan) adalah program keahlian di SMK yang mempelajari seluk-beluk teknologi informasi. Fokus utamanya meliputi perakitan komputer, instalasi sistem operasi, konfigurasi jaringan komputer, hingga pemecahan masalah perangkat keras dan perangkat lunak</p>
                
                <br>
                <h4><li>Multimedia</li></h4>   
                    <p>Jurusan Multimedia adalah program pendidikan yang mempelajari penggabungan elemen teks, gambar, audio, video, dan animasi menggunakan teknologi digital. Jurusan ini berfokus pada pembuatan konten kreatif, baik bersifat linear (seperti film) maupun interaktif (seperti game dan desain web).</p>
                
                <br>
                <h4><li>Akuntansi</li></h4> 
                    <p>Jurusan Akuntansi adalah program studi yang mempelajari metode pencatatan, pengelompokan, penganalisisan, hingga pelaporan transaksi keuangan. Sering disebut sebagai "bahasa bisnis," jurusan ini membekali mahasiswa dengan keahlian menyusun laporan finansial yang vital untuk pengambilan keputusan strategis sebuah perusahaan.</p>
                
            </ul> 
            <br>
        <h3>Fasilitas</h3>
            <ul> 
                <li>Lab Komputer</li> 
                <li>Wifi Sekolah</li> 
                <li>Perpustakaan</li> 
                <li>Lapangan Olahraga</li> 
                <li>Kantin Bersih</li> 
            </ul> 
        <h3>Motto</h3> 
        <p> "Unggul, Terampil, Mandiri" </p> </div>

        <div class="gallery" id="galeri">
        <h2>Galeri Sekolah</h2>

        <div class="gallery-grid">
            <img src="futsal.png" alt="">
            <img src="gotong royong.png" alt="">
            <img src="upacara.png" alt="">
            <img src="kelompok.png" alt="">
        </div>
    </div>
            
    </div>   
    
    <!-- CARDS -->
    <div class="cards">

        <div class="card">

            <i class="fa fa-users"></i>

            <h2><?= $total_siswa ?></h2>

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
        <!-- FORM PENDAFTARAN -->
        <div class="pendaftaran-form" id="form-daftar">

            <h2>Form Pendaftaran Siswa Baru</h2>
            <p class="subtitle">Silakan isi data pendaftaran dengan lengkap</p>

            <form action="tambah.php" method="POST">

                <label>No Pendaftaran</label>
                <input type="text" name="no_pendaftaran" placeholder="Masukkan No Pendaftaran" required>

                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Masukkan Nama Lengkap" required>

                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>

                <label>Asal Sekolah</label>
                <input type="text" name="asal_sekolah" placeholder="Masukkan Asal Sekolah" required>

                <label>Jurusan Pilihan</label>
                <select name="jurusan_pilihan" required>
                    <option value="">Pilih Jurusan</option>
                    <option value="Rekayasa Prangkat Lunak">Rekayasa Perangkat Lunak (RPL)</option>
                    <option value="Teknik Komputer Dan Jaringan">Teknik Komputer Dan Jaringan (TKJ)</option>
                    <option value="Multimedia">Multimedia</option>
                    <option value="Akuntansi">Akuntansi</option>
                </select>

                <label>No Telepon</label>
                <input type="text" name="no_telpon" placeholder="Masukkan No Telpon" required>

                <button type="submit" name="simpan">
                    Daftar Sekarang
                </button>

            </form>

        </div>
        <footer>
            <h3>SMK ALASKA</h3>
            <p>Unggul, Terampil, Mandiri</p>
            <p>&copy; 2026 PPDB Online SMK ALASKA</p>
        </footer>
                
        

</body>
</html>
