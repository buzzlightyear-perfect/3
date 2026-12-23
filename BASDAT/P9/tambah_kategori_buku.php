<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori Buku</title>
</head>
<body>

    <h2>Tambah Kategori Buku</h2>

    <form action="" method="post">
        <label for="nama_kategori">Nama Kategori:</label><br>
        <input type="text" id="nama_kategori" name="nama_kategori" maxlength="20" required><br><br>

        <input type="submit" name="submit" value="Tambah Kategori">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        include 'koneksi.php';

        $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);

        $sql = "INSERT INTO kategori_buku (nama_kategori) VALUES ('$nama_kategori')";

        if (mysqli_query($koneksi, $sql)) {
            echo "Data kategori berhasil ditambahkan!";
            echo "<br><a href='kategori_buku.php'>Kembali ke daftar kategori</a>";
        } else {
            echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        }

        mysqli_close($koneksi);
    }
    ?>

</body>
</html>
