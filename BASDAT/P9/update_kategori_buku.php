<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $kategori_id = (int) $_GET['id'];

    $sql = "SELECT * FROM kategori_buku WHERE kategori_id = $kategori_id";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $nama_kategori = $row['nama_kategori'];
    } else {
        echo "Data tidak ditemukan.";
        exit;
    }
} else {
    echo "ID tidak ditemukan.";
    exit;
}

if (isset($_POST['submit'])) {
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);

    $sql_update = "UPDATE kategori_buku SET nama_kategori='$nama_kategori'
                   WHERE kategori_id=$kategori_id";

    if (mysqli_query($koneksi, $sql_update)) {
        echo "Data kategori berhasil diperbarui!";
        echo "<br><a href='kategori_buku.php'>Kembali ke daftar kategori</a>";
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
    <title>Update Kategori Buku</title>
</head>
<body>

    <h2>Update Kategori Buku</h2>

    <form action="" method="post">
        <label for="nama_kategori">Nama Kategori:</label><br>
        <input type="text" id="nama_kategori" name="nama_kategori" maxlength="20" value="<?php echo $nama_kategori; ?>" required><br><br>

        <input type="submit" name="submit" value="Update Kategori">
    </form>

</body>
</html>
