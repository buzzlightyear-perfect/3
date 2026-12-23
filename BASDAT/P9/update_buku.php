<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $buku_id = (int) $_GET['id'];

    $sql = "SELECT * FROM buku WHERE buku_id = $buku_id";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $judul_buku = $row['judul_buku'];
        $pengarang = $row['pengarang'];
        $tahun_terbit = $row['tahun_terbit'];
        $kategori_id = $row['kategori_id'];
    } else {
        echo "Data tidak ditemukan.";
        exit;
    }
} else {
    echo "ID tidak ditemukan.";
    exit;
}

if (isset($_POST['submit'])) {
    $judul_buku = mysqli_real_escape_string($koneksi, $_POST['judul_buku']);
    $pengarang = mysqli_real_escape_string($koneksi, $_POST['pengarang']);
    $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
    $kategori_id = (int) $_POST['kategori_id'];

    $sql_update = "UPDATE buku SET
                    judul_buku='$judul_buku',
                    pengarang='$pengarang',
                    tahun_terbit='$tahun_terbit',
                    kategori_id=$kategori_id
                   WHERE buku_id=$buku_id";

    if (mysqli_query($koneksi, $sql_update)) {
        echo "Data buku berhasil diperbarui!";
        echo "<br><a href='buku.php'>Kembali ke daftar buku</a>";
        echo "<br><br>";
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        echo "<br><br>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Buku</title>
</head>
<body>

    <h2>Update Buku</h2>

    <form action="" method="post">
        <label for="judul_buku">Judul Buku:</label><br>
        <input type="text" id="judul_buku" name="judul_buku" maxlength="255" value="<?php echo $judul_buku; ?>" required><br><br>

        <label for="pengarang">Pengarang:</label><br>
        <input type="text" id="pengarang" name="pengarang" maxlength="255" value="<?php echo $pengarang; ?>" required><br><br>

        <label for="tahun_terbit">Tahun Terbit:</label><br>
        <input type="text" id="tahun_terbit" name="tahun_terbit" maxlength="255" value="<?php echo $tahun_terbit; ?>" required><br><br>

        <label for="kategori_id">Kategori:</label><br>
        <select id="kategori_id" name="kategori_id" required>
            <?php
            $sql_kategori = "SELECT * FROM kategori_buku ORDER BY nama_kategori";
            $result_kategori = mysqli_query($koneksi, $sql_kategori);

            while ($kategori = mysqli_fetch_assoc($result_kategori)) {
                $selected = ($kategori['kategori_id'] == $kategori_id) ? 'selected' : '';
                echo "<option value='{$kategori['kategori_id']}' $selected>{$kategori['nama_kategori']}</option>";
            }
            ?>
        </select><br><br>

        <input type="submit" name="submit" value="Update Buku">
    </form>

</body>
</html>
