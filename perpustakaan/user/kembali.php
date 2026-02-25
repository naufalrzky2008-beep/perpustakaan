<?php
include '../middleware/auth.php';
include '../config/database.php';

$id_user = $_SESSION['id'];

$data = mysqli_query($conn,"
SELECT transaksi.*, buku.judul 
FROM transaksi
JOIN buku ON transaksi.id_buku=buku.id_buku
WHERE id_user='$id_user' 
AND status='dipinjam'
");
?>

<h2>Kembalikan Buku</h2>
<a href="index.php">Kembali</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
<th>No</th>
<th>Judul</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>
<td><?= $d['tanggal_kembali'] ?></td>
<td>
<a href="../proses/kembali_proses.php?id=<?= $d['id_transaksi'] ?>">
Kembalikan</a>
</td>
</tr>
<?php } ?>

</table>