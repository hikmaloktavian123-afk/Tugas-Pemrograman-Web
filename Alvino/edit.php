<?php
session_start();
require '../Akmal/koneksi.php';

// Halaman edit hanya boleh diakses admin.
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../Ezar/login.php");
    exit;
}

if (!isset($_GET['nim'])) {
    header("Location: ../Ezar/admin.php");
    exit;
}

$nim = $_GET['nim'];

// Mengambil data mahasiswa yang akan diedit.
$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE nim = ?");
mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    header("Location: ../Ezar/admin.php");
    exit;
}

// Update data.
if (isset($_POST['update'])) {
    $nama = strtoupper(trim($_POST['nama']));
    $id_prodi = $_POST['id_prodi'];
    $gender = $_POST['gender'];
    $alamat = trim($_POST['alamat']);
    $kelas = trim($_POST['kelas']);

    $stmt = mysqli_prepare($conn, "UPDATE mahasiswa SET
        nama = ?, id_prodi = ?, gender = ?, alamat = ?, kelas = ?
        WHERE nim = ?");
    mysqli_stmt_bind_param($stmt, "sissss", $nama, $id_prodi, $gender, $alamat, $kelas, $nim);
    mysqli_stmt_execute($stmt);

    header("Location: ../Ezar/admin.php");
    exit;
}

$prodi = mysqli_query($conn, "SELECT * FROM program_studi");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form method="POST">
    <label>Nama</label><br>
    <input type="text" name="nama"
           value="<?php echo htmlspecialchars($data['nama']); ?>" required>
    <br><br>

    <label>NIM</label><br>
    <input type="text" value="<?php echo htmlspecialchars($data['nim']); ?>" disabled>
    <br><br>

    <label>Prodi</label><br>
    <select name="id_prodi" required>
        <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
            <option value="<?php echo $p['id_prodi']; ?>"
                <?php if ($data['id_prodi'] == $p['id_prodi']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($p['nama_prodi']); ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Gender</label><br>
    <input type="radio" name="gender" value="Laki-laki"
        <?php if ($data['gender'] == 'Laki-laki') echo 'checked'; ?> required>
    Laki-laki

    <input type="radio" name="gender" value="Perempuan"
        <?php if ($data['gender'] == 'Perempuan') echo 'checked'; ?>>
    Perempuan
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required><?php echo htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
    <br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas"
           value="<?php echo htmlspecialchars($data['kelas']); ?>" required>
    <br><br>

    <button type="submit" name="update">Update</button>
    <a href="../Ezar/admin.php">Kembali</a>
</form>

</body>
</html>