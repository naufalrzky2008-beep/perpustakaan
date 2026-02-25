<?php
include '../middleware/auth.php';
?>

<h2>Dashboard Siswa</h2>

<h3>Selamat Datang, <?= $_SESSION['nama']; ?></h3>

<a href="buku.php">Lihat Buku</a><br>
<a href="pinjam.php">Pinjam Buku</a><br>
<a href="kembali.php">Kembalikan Buku</a><br>
<a href="riwayat.php">Riwayat Peminjaman</a><br>
<a href="../logout.php">Logout</a>