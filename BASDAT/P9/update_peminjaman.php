<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $peminjaman_id = (int) $_GET['id'];

    $sql = "SELECT * FROM tabel_peminjaman WHERE peminjaman_id = $peminjaman_id";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $anggota_id = $row['anggota_id'];
        $buku_id = $row['buku_id'];
        $petugas_id = $row['petugas_id'];
        $tanggal_peminjaman = $row['tanggal_peminjaman'];
        $tanggal_pengembalian = $row['tanggal_pengembalian'];
    } else {
        echo "Data tidak ditemukan.";
        exit;
    }
} else {
    echo "ID tidak ditemukan.";
    exit;
}

if (isset($_POST['submit'])) {
    $anggota_id = (int) $_POST['anggota_id'];
    $buku_id = (int) $_POST['buku_id'];
    $petugas_id = (int) $_POST['petugas_id'];
    $tanggal_peminjaman = mysqli_real_escape_string($koneksi, $_POST['tanggal_peminjaman']);
    $tanggal_pengembalian = mysqli_real_escape_string($koneksi, $_POST['tanggal_pengembalian']);

    $sql_update = "UPDATE tabel_peminjaman SET
                    anggota_id=$anggota_id,
                    buku_id=$buku_id,
                    petugas_id=$petugas_id,
                    tanggal_peminjaman='$tanggal_peminjaman',
                    tanggal_pengembalian='$tanggal_pengembalian'
                   WHERE peminjaman_id=$peminjaman_id";

    if (mysqli_query($koneksi, $sql_update)) {
        echo "Data peminjaman berhasil diperbarui!";
        echo "<br><a href='peminjaman.php'>Kembali ke daftar peminjaman</a>";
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
    <title>Update Peminjaman</title>
</head>
<body>

    <h2>Update Peminjaman</h2>

    <form action="" method="post">
        <label for="anggota_id">Anggota:</label><br>
        <select id="anggota_id" name="anggota_id" required>
            <?php
            $result_anggota = mysqli_query($koneksi, "SELECT * FROM tabel_anggota ORDER BY nama_anggota");
            while ($anggota = mysqli_fetch_assoc($result_anggota)) {
                $selected = ($anggota['anggota_id'] == $anggota_id) ? 'selected' : '';
                echo "<option value='{$anggota['anggota_id']}' $selected>{$anggota['nama_anggota']}</option>";
            }
            ?>
        </select><br><br>

        <label for="buku_id">Buku:</label><br>
        <select id="buku_id" name="buku_id" required>
            <?php
            $result_buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul_buku");
            while ($buku = mysqli_fetch_assoc($result_buku)) {
                $selected = ($buku['buku_id'] == $buku_id) ? 'selected' : '';
                echo "<option value='{$buku['buku_id']}' $selected>{$buku['judul_buku']}</option>";
            }
            ?>
        </select><br><br>

        <label for="petugas_id">Petugas:</label><br>
        <select id="petugas_id" name="petugas_id" required>
            <?php
            $result_petugas = mysqli_query($koneksi, "SELECT * FROM tabel_petugas ORDER BY nama_petugas");
            while ($petugas = mysqli_fetch_assoc($result_petugas)) {
                $selected = ($petugas['petugas_id'] == $petugas_id) ? 'selected' : '';
                echo "<option value='{$petugas['petugas_id']}' $selected>{$petugas['nama_petugas']}</option>";
            }
            ?>
        </select><br><br>

        <label for="tanggal_peminjaman">Tanggal Peminjaman:</label><br>
        <input type="date" id="tanggal_peminjaman" name="tanggal_peminjaman" value="<?php echo $tanggal_peminjaman; ?>" required><br><br>

        <label for="tanggal_pengembalian">Tanggal Pengembalian:</label><br>
        <input type="date" id="tanggal_pengembalian" name="tanggal_pengembalian" value="<?php echo $tanggal_pengembalian; ?>" required><br><br>

        <input type="submit" name="submit" value="Update Peminjaman">
    </form>

</body>
</html>
