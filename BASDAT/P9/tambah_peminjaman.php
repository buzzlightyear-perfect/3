<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman</title>
</head>
<body>

    <h2>Tambah Peminjaman</h2>

    <?php include 'koneksi.php'; ?>

    <form action="" method="post">
        <label for="anggota_id">Anggota:</label><br>
        <select id="anggota_id" name="anggota_id" required>
            <option value="">-- Pilih Anggota --</option>
            <?php
            $result_anggota = mysqli_query($koneksi, "SELECT * FROM tabel_anggota ORDER BY nama_anggota");
            while ($anggota = mysqli_fetch_assoc($result_anggota)) {
                echo "<option value='{$anggota['anggota_id']}'>{$anggota['nama_anggota']}</option>";
            }
            ?>
        </select><br><br>

        <label for="buku_id">Buku:</label><br>
        <select id="buku_id" name="buku_id" required>
            <option value="">-- Pilih Buku --</option>
            <?php
            $result_buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul_buku");
            while ($buku = mysqli_fetch_assoc($result_buku)) {
                echo "<option value='{$buku['buku_id']}'>{$buku['judul_buku']}</option>";
            }
            ?>
        </select><br><br>

        <label for="petugas_id">Petugas:</label><br>
        <select id="petugas_id" name="petugas_id" required>
            <option value="">-- Pilih Petugas --</option>
            <?php
            $result_petugas = mysqli_query($koneksi, "SELECT * FROM tabel_petugas ORDER BY nama_petugas");
            while ($petugas = mysqli_fetch_assoc($result_petugas)) {
                echo "<option value='{$petugas['petugas_id']}'>{$petugas['nama_petugas']}</option>";
            }
            ?>
        </select><br><br>

        <label for="tanggal_peminjaman">Tanggal Peminjaman:</label><br>
        <input type="date" id="tanggal_peminjaman" name="tanggal_peminjaman" required><br><br>

        <label for="tanggal_pengembalian">Tanggal Pengembalian:</label><br>
        <input type="date" id="tanggal_pengembalian" name="tanggal_pengembalian" required><br><br>

        <input type="submit" name="submit" value="Tambah Peminjaman">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $anggota_id = (int) $_POST['anggota_id'];
        $buku_id = (int) $_POST['buku_id'];
        $petugas_id = (int) $_POST['petugas_id'];
        $tanggal_peminjaman = mysqli_real_escape_string($koneksi, $_POST['tanggal_peminjaman']);
        $tanggal_pengembalian = mysqli_real_escape_string($koneksi, $_POST['tanggal_pengembalian']);

        $sql = "INSERT INTO tabel_peminjaman
                (anggota_id, buku_id, petugas_id, tanggal_peminjaman, tanggal_pengembalian)
                VALUES
                ($anggota_id, $buku_id, $petugas_id, '$tanggal_peminjaman', '$tanggal_pengembalian')";

        if (mysqli_query($koneksi, $sql)) {
            echo "Data peminjaman berhasil ditambahkan!";
            echo "<br><a href='peminjaman.php'>Kembali ke daftar peminjaman</a>";
        } else {
            echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        }
    }

    mysqli_close($koneksi);
    ?>

</body>
</html>
