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
        .container { 
            max-width: 900px; 
            margin: 30px auto; 
            background: white; 
            padding: 25px; 
            border-radius: 6px; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.1); 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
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
        <h2>Data Anggota</h2>
        <a href="tambahanggota.php" class="btn-link">Tambah Anggota</a>

        <?php
        require 'koneksi.php';
        $sql = "SELECT * FROM anggota";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
        ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIM/NIP</th>
                    <th>Jurusan/Prodi</th>
                    <th>No Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['nim_nip']) ?></td>
                    <td><?= htmlspecialchars($row['jurusan_prodi']) ?></td>
                    <td><?= htmlspecialchars($row['no_telepon']) ?></td>
                    <td class="aksi">
                        <a href="editanggota.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                        <a href="hapusanggota.php?id=<?= $row['id'] ?>" class="btn-hapus"
                        onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
            <p class="empty-msg">Belum ada data anggota.</p>
        <?php } ?>
    </div>

    <footer>&copy; 2026 D3 RPLA Telkom University</footer>

</body>
</html>
