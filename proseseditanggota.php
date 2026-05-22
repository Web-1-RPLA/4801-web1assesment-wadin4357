<?php
require 'koneksi.php';

$id      = (int) $_POST['id'];
$nama    = mysqli_real_escape_string($conn, $_POST['nama']);
$nim     = mysqli_real_escape_string($conn, $_POST['nim']);
$jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
$no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);

$sql = "UPDATE anggota SET nama='$nama', nim_nip='$nim', jurusan_prodi='$jurusan', no_telepon='$no_telp' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: anggota.php");
    exit();
} else {
    echo "Gagal mengupdate data: " . mysqli_error($conn);
}
?>
