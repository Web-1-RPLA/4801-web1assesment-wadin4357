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
        <h2>Tambah Anggota Baru</h2>
        <form action="prosesanggota.php" method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label>NIM / NIP</label>
                <input type="text" name="nim" placeholder="Masukkan NIM/NIP" required>
            </div>
            <div class="form-group">
                <label>Jurusan / Prodi</label>
                <input type="text" name="jurusan" placeholder="Masukkan jurusan/prodi" required>
            </div>
            <div class="form-group">
                <label>No Telepon</label>
                <input type="text" name="no_telp" placeholder="Masukkan no telepon" required>
            </div>
            <button type="submit" class="btn-submit">Simpan Data</button>
            <a href="anggota.php" class="btn-batal">Batal</a>
        </form>
    </div>

    <footer>&copy; 2026 D3 RPLA Telkom University</footer>

</body>
</html>
