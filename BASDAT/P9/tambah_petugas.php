<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Petugas</title>
</head>
<body>

    <h2>Tambah Petugas</h2>

    <form action="" method="post">
        <label for="nama_petugas">Nama Petugas:</label><br>
        <input type="text" id="nama_petugas" name="nama_petugas" maxlength="30" required><br><br>

        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select><br><br>

        <label for="no_hp">No HP:</label><br>
        <input type="text" id="no_hp" name="no_hp" maxlength="15" required><br><br>

        <input type="submit" name="submit" value="Tambah Petugas">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        include 'koneksi.php';

        $nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
        $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

        $sql = "INSERT INTO tabel_petugas (nama_petugas, jenis_kelamin, no_hp)
                VALUES ('$nama_petugas', '$jenis_kelamin', '$no_hp')";

        if (mysqli_query($koneksi, $sql)) {
            echo "Data petugas berhasil ditambahkan!";
            echo "<br><a href='petugas.php'>Kembali ke daftar petugas</a>";
        } else {
            echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        }

        mysqli_close($koneksi);
    }
    ?>

</body>
</html>
