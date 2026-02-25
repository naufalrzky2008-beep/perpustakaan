<?php
include '../middleware/auth.php';
include '../config/database.php';

$user = mysqli_query($conn,"SELECT * FROM users WHERE role='siswa'");
$buku = mysqli_query($conn,"SELECT * FROM buku");

$data = mysqli_query($conn,"
SELECT transaksi.*, users.nama, buku.judul 
FROM transaksi 
JOIN users ON transaksi.id_user = users.id
JOIN buku ON transaksi.id_buku = buku.id_buku
");
?>

<h2>Transaksi Peminjaman Buku</h2>

<a href="index.php">Kembali</a>
<br><br>

<form action="../proses/pinjam_proses.php" method="POST">

Pilih Siswa :
<select name="id_user" required>
<option value="">--Pilih--</option>
<?php while($u=mysqli_fetch_assoc($user)){ ?>
<option value="<?= $u['id'] ?>"><?= $u['nama'] ?></option>
<?php } ?>
</select>
<br><br>

Pilih Buku :
<select name="id_buku" required>
<option value="">--Pilih--</option>
<?php while($b=mysqli_fetch_assoc($buku)){ ?>
<option value="<?= $b['id_buku'] ?>"><?= $b['judul'] ?></option>
<?php } ?>
</select>
<br><br>

Tanggal Pinjam :
<input type="date" name="tgl_pinjam" required><br><br>

Tanggal Kembali :
<input type="date" name="tgl_kembali" required><br><br>

<button type="submit" name="pinjam">Pinjam Buku</button>

</form>

<br><br>

<table border="1" cellpadding="10">
<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>
<td><?= $d['tanggal_kembali'] ?></td>
<td><?= $d['status'] ?></td>
<td>
<?php if($d['status']=='dipinjam'){ ?>
<a href="../proses/kembali_proses.php?id=<?= $d['id_transaksi'] ?>">
Kembalikan</a>
<?php } ?>
</td>
</tr>
<?php } ?>

</table>