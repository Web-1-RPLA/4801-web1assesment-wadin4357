<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>49-01 607062530009 Wisnu Adi Nugroho</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #28a745; 
            color: #fff; 
            padding: 20px 0; 
            text-align:center;
        }

        nav {
            background-color: #333;
            overflow: hidden;
        }
        nav a {
            float: left;
            display: block;
            color: #f2f2f2;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }
        nav a:hover {
            background-color: #ddd;
            color: black;
        }
        .content {
            text-align: center;
            margin-top: 50px;
        }
        footer {
            background-color: #333;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            position: fixed;
            left: 0;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

    <header>
        <h1>Perpustakaan D3 RPLA Telkom University</h1>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="anggota.php">Anggota</a>
        <a href="buku.php">Buku</a>
        <a href="peminjaman.php">Peminjaman</a>
    </nav>

    <div class="container">
        <h2>Edit Anggota</h2>
        <?php
        require 'koneksi.php';
        $id = (int) $_GET['id'];
        $sql = "SELECT * FROM anggota WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if (!$row) {
            echo "<p>Data tidak ditemukan.</p>";
            echo "<a href='anggota.php'>Kembali</a>";
            exit();
        }
        ?>
        <form action="proseseditanggota.php" method="POST">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label>NIM/NIP</label>
                <input type="text" name="nim" value="<?= htmlspecialchars($row['nim_nip']) ?>" required>
            </div>
            <div class="form-group">
                <label>Jurusan/Prodi</label>
                <input type="text" name="jurusan" value="<?= htmlspecialchars($row['jurusan_prodi']) ?>" required>
            </div>
            <div class="form-group">
                <label>No Telepon</label>
                <input type="text" name="no_telp" value="<?= htmlspecialchars($row['no_telepon']) ?>" required>
            </div>
            <button type="submit" class="btn-update">Update</button>
            <a href="anggota.php" class="btn-batal">Batal</a>
        </form>
    </div>

    <footer>&copy; 2026 D3 RPLA Telkom University</footer>

</body>
</html>
