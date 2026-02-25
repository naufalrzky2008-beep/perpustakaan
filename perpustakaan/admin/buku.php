<?php
include '../middleware/auth.php';
include '../config/database.php';

$data = mysqli_query($conn,"SELECT * FROM buku");
?>

<h2>Data Buku</h2>

<a href="index.php">Kembali</a>
<br><br>

<form action="../proses/buku_proses.php" method="POST">
    Judul :
    <input type="text" name="judul" required><br><br>

    Penulis :
    <input type="text" name="penulis" required><br><br>

    Penerbit :
    <input type="text" name="penerbit" required><br><br>

    Tahun :
    <input type="number" name="tahun" required><br><br>

    Stok :
    <input type="number" name="stok" required><br><br>

    <button type="submit" name="tambah">Tambah Buku</button>
</form>

<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>Tahun</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($b = mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $b['judul'] ?></td>
    <td><?= $b['penulis'] ?></td>
    <td><?= $b['penerbit'] ?></td>
    <td><?= $b['tahun_terbit'] ?></td>
    <td><?= $b['stok'] ?></td>
    <td>
        <a href="../proses/buku_proses.php?hapus=<?= $b['id_buku'] ?>">
        Hapus</a>
    </td>
</tr>
<?php } ?>

</table>