<?php
include '../middleware/auth.php';
include '../config/database.php';

$data = mysqli_query($conn,"SELECT * FROM buku");
?>

<h2>Daftar Buku</h2>
<a href="index.php">Kembali</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
<th>No</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Stok</th>
</tr>

<?php $no=1; while($b=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $b['judul'] ?></td>
<td><?= $b['penulis'] ?></td>
<td><?= $b['penerbit'] ?></td>
<td><?= $b['tahun_terbit'] ?></td>
<td><?= $b['stok'] ?></td>
</tr>
<?php } ?>

</table>