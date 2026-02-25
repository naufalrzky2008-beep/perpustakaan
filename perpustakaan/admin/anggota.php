<?php
include '../middleware/auth.php';
include '../config/database.php';

$data = mysqli_query($conn,"SELECT * FROM anggota");
?>

<h2>Data Anggota</h2>

<a href="index.php">Kembali</a>
<br><br>

<form action="../proses/anggota_proses.php" method="POST">
    Nama :
    <input type="text" name="nama" required><br><br>

    Kelas :
    <input type="text" name="kelas" required><br><br>

    Alamat :
    <textarea name="alamat" required></textarea><br><br>

    No HP :
    <input type="text" name="no_hp" required><br><br>

    <button type="submit" name="tambah">Tambah Anggota</button>
</form>

<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Alamat</th>
    <th>No HP</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($a = mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $a['nama'] ?></td>
    <td><?= $a['kelas'] ?></td>
    <td><?= $a['alamat'] ?></td>
    <td><?= $a['no_hp'] ?></td>
    <td>
        <a href="../proses/anggota_proses.php?hapus=<?= $a['id_anggota'] ?>">
        Hapus</a>
    </td>
</tr>
<?php } ?>

</table>
