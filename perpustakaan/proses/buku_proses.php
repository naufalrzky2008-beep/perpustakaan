<?php
include '../config/database.php';

if(isset($_POST['tambah'])){

    $judul    = $_POST['judul'];
    $penulis  = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun    = $_POST['tahun'];
    $stok     = $_POST['stok'];

    mysqli_query($conn,"INSERT INTO buku 
    VALUES(NULL,'$judul','$penulis','$penerbit','$tahun','$stok',NOW())");

    header("location:../admin/buku.php");
}

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM buku 
    WHERE id_buku='$id'");

    header("location:../admin/buku.php");
}
?>