
<?php
$conn = mysqli_connect("localhost", "root", "", "mahasiswa");

// Simpan data
if (isset($_POST['simpan'])) {
    $nama = strtoupper($_POST['nama']);
    $nim = $_POST['nim'];
    $id_prodi = $_POST['id_prodi'];
    $gender = $_POST['gender'];
    $alamat = $_POST['alamat'];
    $kelas = $_POST['kelas'];

    mysqli_query($conn, "INSERT INTO mahasiswa
        (nama, nim, id_prodi, gender, alamat, kelas)
        VALUES
        ('$nama', '$nim', '$id_prodi', '$gender', '$alamat', '$kelas')");

    header("Location: index.php");
    exit;
}

// Mengambil daftar program studi
$prodi = mysqli_query($conn, "SELECT * FROM program_studi");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Data Mahasiswa</title>
</head>
<body>

<h2>Form Input Data Mahasiswa</h2>

<form method="POST">

    <label>Nama</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>NIM</label><br>
    <input type="text" name="nim" required>
    <br><br>

    <label>Prodi</label><br>
    <select name="id_prodi" required>
        <option value="">-- Pilih Prodi --</option>

        <?php while ($p = mysqli_fetch_assoc($prodi)) { ?>
            <option value="<?php echo $p['id_prodi']; ?>">
                <?php echo $p['nama_prodi']; ?>
            </option>
        <?php } ?>

    </select>
    <br><br>

    <label>Gender</label><br>
    <input type="radio" name="gender" value="Laki-laki" required>
    Laki-laki

    <input type="radio" name="gender" value="Perempuan">
    Perempuan
    <br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" required></textarea>
    <br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas" required>
    <br><br>

    <button type="submit" name="simpan">Simpan</button>
    <a href="index.php">Kembali</a>

</form>

</body>
</html>
