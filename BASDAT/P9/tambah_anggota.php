<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Anggota</title>
</head>
<body>

    <h2>Tambah Anggota Baru</h2>

    <form action="" method="post">
        <label for="nama_anggota">Nama Anggota:</label><br>
        <input type="text" id="nama_anggota" name="nama_anggota" maxlength="30" required><br><br>

        <label for="alamat">Alamat:</label><br>
        <input type="text" id="alamat" name="alamat" required><br><br>

        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select><br><br>

        <label for="no_hp">No HP:</label><br>
        <input type="text" id="no_hp" name="no_hp" maxlength="10" required><br><br>

        <input type="submit" name="submit" value="Tambah Anggota">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        // Koneksi ke database
        include 'koneksi.php';

        // Mengambil data dari form
        $nama_anggota = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
        $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
        $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
        $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);

        // Query untuk menambahkan data anggota
        $sql = "INSERT INTO tabel_anggota (nama_anggota, alamat, no_hp, jenis_kelamin)
                VALUES ('$nama_anggota', '$alamat', '$no_hp', '$jenis_kelamin')";

        // Menjalankan query
        if (mysqli_query($koneksi, $sql)) {
            echo "Data anggota berhasil ditambahkan!";
            echo "<br><a href='anggota.php'>Kembali ke daftar anggota</a>";
        } else {
            echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        }

        // Menutup koneksi
        mysqli_close($koneksi);
    }
    ?>

</body>
</html>
