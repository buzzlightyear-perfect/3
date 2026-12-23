<?php
// Koneksi ke database
include 'koneksi.php';

// Cek apakah ada ID yang dikirimkan melalui URL
if (isset($_GET['id'])) {
    $anggota_id = (int) $_GET['id'];

    // Query untuk mendapatkan data anggota berdasarkan ID
    $sql = "SELECT * FROM tabel_anggota WHERE anggota_id = $anggota_id";
    $result = mysqli_query($koneksi, $sql);

    // Jika data ditemukan, tampilkan di form
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $nama_anggota = $row['nama_anggota'];
        $alamat = $row['alamat'];
        $jenis_kelamin = $row['jenis_kelamin'];
        $no_hp = $row['no_hp'];
    } else {
        echo "Data tidak ditemukan.";
        exit;
    }
} else {
    echo "ID tidak ditemukan.";
    exit;
}

// Proses update data ketika form disubmit
if (isset($_POST['submit'])) {
    $nama_anggota = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    // Query update data anggota
    $sql_update = "UPDATE tabel_anggota SET
                    nama_anggota='$nama_anggota',
                    alamat='$alamat',
                    jenis_kelamin='$jenis_kelamin',
                    no_hp='$no_hp'
                   WHERE anggota_id=$anggota_id";

    if (mysqli_query($koneksi, $sql_update)) {
        echo "Data anggota berhasil diperbarui!";
        echo "<br><a href='anggota.php'>Kembali ke daftar anggota</a>";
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
    <title>Update Anggota</title>
</head>
<body>

    <h2>Update Anggota</h2>

    <form action="" method="post">
        <label for="nama_anggota">Nama Anggota:</label><br>
        <input type="text" id="nama_anggota" name="nama_anggota" maxlength="30" value="<?php echo $nama_anggota; ?>" required><br><br>

        <label for="alamat">Alamat:</label><br>
        <input type="text" id="alamat" name="alamat" value="<?php echo $alamat; ?>" required><br><br>

        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="L" <?php if ($jenis_kelamin == 'L') echo 'selected'; ?>>Laki-laki</option>
            <option value="P" <?php if ($jenis_kelamin == 'P') echo 'selected'; ?>>Perempuan</option>
        </select><br><br>

        <label for="no_hp">No HP:</label><br>
        <input type="text" id="no_hp" name="no_hp" maxlength="10" value="<?php echo $no_hp; ?>" required><br><br>

        <input type="submit" name="submit" value="Update Anggota">
    </form>

</body>
</html>
