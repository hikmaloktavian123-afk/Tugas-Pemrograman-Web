<?php
session_start();
require '../Akmal/koneksi.php';

// Hanya admin yang boleh membuka halaman ini.
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Logout langsung dari halaman admin.
if (isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit;
}

// Hapus data mahasiswa.
if (isset($_POST['hapus'])) {
    $nim = $_POST['nim'];

    $stmt = mysqli_prepare($conn, "DELETE FROM mahasiswa WHERE nim = ?");
    mysqli_stmt_bind_param($stmt, "s", $nim);
    mysqli_stmt_execute($stmt);

    header("Location: admin.php");
    exit;
}

// Mengambil seluruh data mahasiswa dan nama program studi.
$query = mysqli_query($conn, "
    SELECT mahasiswa.*, program_studi.nama_prodi
    FROM mahasiswa
    JOIN program_studi
    ON mahasiswa.id_prodi = program_studi.id_prodi
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Data Mahasiswa</title>
</head>
<body>

<h2>Selamat Datang Min!</h2>

<form method="POST" style="display:inline;">
    <button type="submit" name="logout">Logout</button>
</form>

<br><br>
<a href="../Hikmal/input.php">Tambah Data</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Prodi</th>
        <th>Gender</th>
        <th>Alamat</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </thead>

    <?php
    $no = 1;
    while ($data = mysqli_fetch_assoc($query)) {
    ?>
    <tbody>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($data['nama']); ?></td>
        <td><?php echo htmlspecialchars($data['nim']); ?></td>
        <td><?php echo htmlspecialchars($data['nama_prodi']); ?></td>
        <td><?php echo htmlspecialchars($data['gender']); ?></td>
        <td><?php echo htmlspecialchars($data['alamat'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['kelas']); ?></td>
        <td>
            <a href="../Alvino/edit.php?nim=<?php echo urlencode($data['nim']); ?>">Edit</a> |

            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus data?');">
                <input type="hidden" name="nim"
                       value="<?php echo htmlspecialchars($data['nim']); ?>">
                <button type="submit" name="hapus">Hapus</button>
            </form>
        </td>
    </tbody>
    <?php } ?>
</table>

</body>
</html>