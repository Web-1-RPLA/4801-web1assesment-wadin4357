<?php
require 'koneksi.php';

$kode_buku    = mysqli_real_escape_string($conn, $_POST['kode_buku']);
$judul        = mysqli_real_escape_string($conn, $_POST['judul']);
$pengarang    = mysqli_real_escape_string($conn, $_POST['pengarang']);
$tahun_terbit = (int) $_POST['tahun_terbit'];
$stok         = (int) $_POST['stok'];

$sql = "INSERT INTO buku (kode_buku, judul, pengarang, tahun_terbit, jumlah_stok)
        VALUES ('$kode_buku', '$judul', '$pengarang', '$tahun_terbit', '$stok')";

if (mysqli_query($conn, $sql)) {
    header("Location: buku.php");
    exit();
} else {
    echo "Gagal menyimpan data buku: " . mysqli_error($conn);
}
?>
