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
        <h2>Tambah Buku Baru</h2>
        <form action="prosesbuku.php" method="POST">
            <div class="form-group">
                <label>Kode Buku</label>
                <input type="text" name="kode_buku" placeholder="Contoh: 01" required>
            </div>
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" placeholder="Masukkan judul buku" required>
            </div>
            <div class="form-group">
                <label>Pengarang</label>
                <input type="text" name="pengarang" placeholder="Nama pengarang" required>
            </div>
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" placeholder="Contoh: 2021" min="1900" max="2099" required>
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="stok" value="1" min="0" required>
            </div>
            <button type="submit" class="btn-submit">Simpan Buku</button>
            <a href="buku.php" class="btn-batal">Batal</a>
        </form>
    </div>

    <footer>&copy; 2026 D3 RPLA Telkom University</footer>

</body>
</html>
