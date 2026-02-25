<?php
include '../middleware/auth.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="sidebar">
    <h2>📚 PerpusApp</h2>

    <a href="index.php">Dashboard</a>
    <a href="buku.php">Kelola Buku</a>
    <a href="anggota.php">Kelola Anggota</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="laporan.php">Laporan</a>
    <a href="../logout.php" class="logout">Logout</a>
</div>

<div class="main">

<div class="topbar">
    <h3>Dashboard Admin</h3>
    <span>👋 <?= $_SESSION['nama']; ?></span>
</div>

<div class="cards">

<div class="card">
    <h4>📖 Buku</h4>
    <p>Manajemen Buku</p>
</div>

<div class="card">
    <h4>👥 Anggota</h4>
    <p>Data Siswa</p>
</div>

<div class="card">
    <h4>🔄 Transaksi</h4>
    <p>Peminjaman</p>
</div>

<div class="card">
    <h4>📊 Laporan</h4>
    <p>Riwayat</p>
</div>

</div>

</div>

</body>
</html>