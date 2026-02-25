<?php
include '../config/database.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM transaksi WHERE id_transaksi='$id'
");

$d = mysqli_fetch_assoc($data);
$id_buku = $d['id_buku'];

mysqli_query($conn,"UPDATE transaksi 
SET status='dikembalikan'
WHERE id_transaksi='$id'");

mysqli_query($conn,"UPDATE buku 
SET stok = stok + 1 
WHERE id_buku='$id_buku'");

header("location:../admin/transaksi.php");
?>