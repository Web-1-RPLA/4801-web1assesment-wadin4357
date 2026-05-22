<?php
require 'koneksi.php';

$nama    = mysqli_real_escape_string($conn, $_POST['nama']);
$nim     = mysqli_real_escape_string($conn, $_POST['nim']);
$jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
$no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);

$sql = "INSERT INTO anggota (nama, nim_nip, jurusan_prodi, no_telepon) VALUES ('$nama', '$nim', '$jurusan', '$no_telp')";

if (mysqli_query($conn, $sql)) {
    header("Location: anggota.php");
    exit();
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>
