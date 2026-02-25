<?php
session_start();
include '../config/database.php';

$username = $_POST['username'];
$password = MD5($_POST['password']);

$data = mysqli_query($conn,"SELECT * FROM users 
WHERE username='$username' AND password='$password'");

$cek = mysqli_num_rows($data);
$user = mysqli_fetch_assoc($data);

if($cek > 0){

    $_SESSION['id']   = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    if($user['role'] == 'admin'){
        header("location:../admin/index.php");
    }else{
        header("location:../user/index.php");
    }

}else{
    echo "<script>
    alert('Login Gagal!');
    window.location='../login.php';
    </script>";
}
?>