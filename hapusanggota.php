<?php
require 'koneksi.php';

$id = (int) $_GET['id'];
$sql = "DELETE FROM anggota WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: anggota.php");
    exit();
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
