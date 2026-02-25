<?php
include '../config/database.php';

if(isset($_POST['pinjam'])){

$id_user     = $_POST['id_user'];
$id_buku     = $_POST['id_buku'];
$tgl_pinjam  = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];

mysqli_query($conn,"INSERT INTO transaksi
VALUES(NULL,'$id_user','$id_buku',
'$tgl_pinjam','$tgl_kembali','dipinjam')");

mysqli_query($conn,"UPDATE buku 
SET stok = stok - 1 
WHERE id_buku='$id_buku'");

header("location:../admin/transaksi.php");
}
?>