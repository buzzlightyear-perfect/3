<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $petugas_id = (int) $_GET['id'];

    $sql = "SELECT * FROM tabel_petugas WHERE petugas_id = $petugas_id";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $nama_petugas = $row['nama_petugas'];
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

if (isset($_POST['submit'])) {
    $nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    $sql_update = "UPDATE tabel_petugas SET
                    nama_petugas='$nama_petugas',
                    jenis_kelamin='$jenis_kelamin',
                    no_hp='$no_hp'
                   WHERE petugas_id=$petugas_id";

    if (mysqli_query($koneksi, $sql_update)) {
        echo "Data petugas berhasil diperbarui!";
        echo "<br><a href='petugas.php'>Kembali ke daftar petugas</a>";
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
    <title>Update Petugas</title>
</head>
<body>

    <h2>Update Petugas</h2>

    <form action="" method="post">
        <label for="nama_petugas">Nama Petugas:</label><br>
        <input type="text" id="nama_petugas" name="nama_petugas" maxlength="30" value="<?php echo $nama_petugas; ?>" required><br><br>

        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="L" <?php if ($jenis_kelamin == 'L') echo 'selected'; ?>>Laki-laki</option>
            <option value="P" <?php if ($jenis_kelamin == 'P') echo 'selected'; ?>>Perempuan</option>
        </select><br><br>

        <label for="no_hp">No HP:</label><br>
        <input type="text" id="no_hp" name="no_hp" maxlength="15" value="<?php echo $no_hp; ?>" required><br><br>

        <input type="submit" name="submit" value="Update Petugas">
    </form>

</body>
</html>
