<?php
include '../middleware/auth.php';
include '../config/database.php';

$buku = mysqli_query($conn,"SELECT * FROM buku WHERE stok > 0");
?>

<h2>Pinjam Buku</h2>
<a href="index.php">Kembali</a>
<br><br>

<form action="../proses/pinjam_proses.php" method="POST">

<input type="hidden" name="id_user" 
value="<?= $_SESSION['id']; ?>">

Pilih Buku :
<select name="id_buku" required>
<option value="">--Pilih Buku--</option>
<?php while($b=mysqli_fetch_assoc($buku)){ ?>
<option value="<?= $b['id_buku'] ?>">
<?= $b['judul'] ?> (Stok: <?= $b['stok'] ?>)
</option>
<?php } ?>
</select>
<br><br>

Tanggal Pinjam :
<input type="date" name="tgl_pinjam" required><br><br>

Tanggal Kembali :
<input type="date" name="tgl_kembali" required><br><br>

<button type="submit" name="pinjam">Pinjam</button>
</form>