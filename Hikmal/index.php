
<?php
$conn = mysqli_connect("localhost", "root", "", "mahasiswa");

// Hapus data
if (isset($_POST['hapus'])) {
    $nim = $_POST['nim'];

    mysqli_query($conn, "DELETE FROM mahasiswa WHERE nim='$nim'");

    header("Location: index.php");
    exit;
}

// Mengambil data mahasiswa dan program studi
$query = mysqli_query($conn, "
    SELECT mahasiswa.*, program_studi.nama_prodi
    FROM mahasiswa
    JOIN program_studi
    ON mahasiswa.id_prodi = program_studi.id_prodi
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="input.php">Tambah Data</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Prodi</th>
        <th>Gender</th>
        <th>Alamat</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;

    while ($data = mysqli_fetch_assoc($query)) {
    ?>

    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['nim']; ?></td>
        <td><?php echo $data['nama_prodi']; ?></td>
        <td><?php echo $data['gender']; ?></td>
        <td><?php echo $data['alamat']; ?></td>
        <td><?php echo $data['kelas']; ?></td>
        <td>
            <a href="edit.php?nim=<?php echo $data['nim']; ?>">Edit</a>

            |

            <form method="POST" style="display:inline;"
                onsubmit="return confirm('Yakin ingin menghapus data?');">

                <input type="hidden" name="nim"
                    value="<?php echo $data['nim']; ?>">

                <button type="submit" name="hapus">Hapus</button>
            </form>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
