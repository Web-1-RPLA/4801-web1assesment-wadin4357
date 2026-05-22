<?php
require 'koneksi.php';

$anggota      = mysqli_real_escape_string($conn, $_POST['anggota']);
$buku         = mysqli_real_escape_string($conn, $_POST['buku']);
$tanggal_pinjam = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);

$sql = "INSERT INTO peminjaman (anggota, buku, tanggal_pinjam)
        VALUES ('$anggota', '$buku', '$tanggal_pinjam')";

if (mysqli_query($conn, $sql)) {
    header("Location: peminjaman.php");
    exit();
} else {
    echo "Gagal menyimpan data peminjaman: " . mysqli_error($conn);
}
?>
