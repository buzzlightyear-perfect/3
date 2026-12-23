<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
</head>
<body>

    <h2>Tambah Buku</h2>

    <form action="" method="post">
        <label for="judul_buku">Judul Buku:</label><br>
        <input type="text" id="judul_buku" name="judul_buku" maxlength="255" required><br><br>

        <label for="pengarang">Pengarang:</label><br>
        <input type="text" id="pengarang" name="pengarang" maxlength="255" required><br><br>

        <label for="tahun_terbit">Tahun Terbit:</label><br>
        <input type="text" id="tahun_terbit" name="tahun_terbit" maxlength="255" required><br><br>

        <label for="kategori_id">Kategori:</label><br>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            include 'koneksi.php';

            $sql_kategori = "SELECT * FROM kategori_buku ORDER BY nama_kategori";
            $result_kategori = mysqli_query($koneksi, $sql_kategori);

            while ($kategori = mysqli_fetch_assoc($result_kategori)) {
                echo "<option value='{$kategori['kategori_id']}'>{$kategori['nama_kategori']}</option>";
            }
            ?>
        </select><br><br>

        <input type="submit" name="submit" value="Tambah Buku">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $judul_buku = mysqli_real_escape_string($koneksi, $_POST['judul_buku']);
        $pengarang = mysqli_real_escape_string($koneksi, $_POST['pengarang']);
        $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
        $kategori_id = (int) $_POST['kategori_id'];

        $sql = "INSERT INTO buku (judul_buku, pengarang, tahun_terbit, kategori_id)
                VALUES ('$judul_buku', '$pengarang', '$tahun_terbit', $kategori_id)";

        if (mysqli_query($koneksi, $sql)) {
            echo "Data buku berhasil ditambahkan!";
            echo "<br><a href='buku.php'>Kembali ke daftar buku</a>";
        } else {
            echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        }

        mysqli_close($koneksi);
    }
    ?>

</body>
</html>
