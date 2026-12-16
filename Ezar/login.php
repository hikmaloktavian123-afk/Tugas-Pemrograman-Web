<?php
session_start();
require '../Akmal/koneksi.php';

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin.php");
        exit;
    } elseif ($_SESSION['role'] == 'user') {
        header("Location: ../Fahim/dashboard.php");
        exit;
    }
}

$pesan = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Periksa akun admin terlebih dahulu.
    $stmt = mysqli_prepare($conn, "SELECT username, password FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $hasil_admin = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($hasil_admin);

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['role'] = 'admin';
        $_SESSION['username'] = $admin['username'];

        header("Location: admin.php");
        exit;
    }

    // Jika bukan admin, periksa login mahasiswa: username = NIM dan password = NIM.
    $stmt = mysqli_prepare($conn, "SELECT nim FROM mahasiswa WHERE nim = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $hasil_user = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil_user);

    if ($user && $password === $user['nim']) {
        $_SESSION['role'] = 'user';
        $_SESSION['nim'] = $user['nim'];

        header("Location: ../Fahim/dashboard.php");
        exit;
    }

    $pesan = "Username atau password salah.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>

    <?php if ($pesan != "") { ?>
        <p style="color:red;"><?php echo htmlspecialchars($pesan); ?></p>
    <?php } ?>

    <form method="POST" action="">
        <label>Username</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>