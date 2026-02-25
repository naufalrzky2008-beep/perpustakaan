<?php
include '../config/database.php';

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = MD5($_POST['password']);

$query = mysqli_query($conn,"INSERT INTO users 
VALUES(NULL,'$nama','$username','$password','siswa',NOW())");

if($query){
    echo "<script>
    alert('Register Berhasil!');
    window.location='../login.php';
    </script>";
}else{
    echo "Register Gagal!";
}
?>