<?php
session_start();
require '../Akmal/koneksi.php';

// Hanya user yang sudah login yang boleh membuka halaman ini.
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: ../Ezar/login.php");
    exit;
}

// Logout langsung dari halaman dashboard.
if (isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location: ../Ezar/login.php");
    exit;
}

// Mengambil data berdasarkan NIM user yang sedang login.
$nim = $_SESSION['nim'];
$stmt = mysqli_prepare($conn, "
    SELECT mahasiswa.*, program_studi.nama_prodi
    FROM mahasiswa
    JOIN program_studi
    ON mahasiswa.id_prodi = program_studi.id_prodi
    WHERE mahasiswa.nim = ?
");
mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa</title>
</head>
<body>

<h2>Selamat Datang <?= htmlspecialchars($data['nama']); ?></h2>

<form method="POST">
    <button type="submit" name="logout">Logout</button>
</form>

<?php if ($data) { ?>
    <h3>Data Saya</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr><th>Nama</th><td><?php echo htmlspecialchars($data['nama']); ?></td></tr>
        <tr><th>NIM</th><td><?php echo htmlspecialchars($data['nim']); ?></td></tr>
        <tr><th>Program Studi</th><td><?php echo htmlspecialchars($data['nama_prodi']); ?></td></tr>
        <tr><th>Gender</th><td><?php echo htmlspecialchars($data['gender']); ?></td></tr>
        <tr><th>Alamat</th><td><?php echo htmlspecialchars($data['alamat'] ?? ''); ?></td></tr>
        <tr><th>Kelas</th><td><?php echo htmlspecialchars($data['kelas']); ?></td></tr>
    </table>
<?php } else { ?>
    <p>Data mahasiswa tidak ditemukan.</p>
<?php } ?>

</body>
</html>