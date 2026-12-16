<?php
$conn = mysqli_connect("localhost", "root", "", "mahasiswa");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>