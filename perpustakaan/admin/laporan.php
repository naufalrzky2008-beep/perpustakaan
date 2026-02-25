<?php
include '../middleware/auth.php';
include '../config/database.php';

$data = mysqli_query($conn,"
SELECT transaksi.*, users.nama, buku.judul
FROM transaksi
JOIN users ON transaksi.id_user = users.id
JOIN buku ON transaksi.id_buku = buku.id_buku
ORDER BY id_transaksi DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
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
    <h3>Laporan Peminjaman Buku</h3>
</div>

<div class="table-box">

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>
<td><?= $d['tanggal_kembali'] ?></td>
<td>
<span class="status <?= $d['status'] ?>">
<?= $d['status'] ?>
</span>
</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>