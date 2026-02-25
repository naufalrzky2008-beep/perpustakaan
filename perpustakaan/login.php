<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login Perpustakaan</h2>

<form action="proses/login_proses.php" method="POST">
    Username : <br>
    <input type="text" name="username" required><br><br>

    Password : <br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<a href="register.php">Register</a>

</body>
</html>