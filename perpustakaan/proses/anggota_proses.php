<?php
include '../config/database.php';

if(isset($_POST['tambah'])){

    $nama   = $_POST['nama'];
    $kelas  = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    mysqli_query($conn,"INSERT INTO anggota 
    VALUES(NULL,'$nama','$kelas','$alamat','$no_hp',NOW())");

    header("location:../admin/anggota.php");
}

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM anggota 
    WHERE id_anggota='$id'");

    header("location:../admin/anggota.php");
}
?>