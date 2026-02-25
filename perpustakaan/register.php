<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="form-container">
    <h2>Register Siswa</h2>

    <form action="proses/register_proses.php" method="POST">
        
        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Register</button>

        <p>Sudah punya akun?</p>
        <a href="login.php" class="link">Login disini</a>

    </form>
</div>

</body>
</html>