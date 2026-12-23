
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Denda</title>
</head>
<body>

    <h2>Data Denda Peminjaman</h2>

    <?php
    include 'koneksi.php';

    // Query JOIN data denda
    $sql = "SELECT
                tabel_dneda.denda_id,
                tabel_peminjaman.peminjaman_id,
                tabel_anggota.nama_anggota,
                tabel_dneda.jumlah_denda
            FROM tabel_dneda
            INNER JOIN tabel_peminjaman
                ON tabel_dneda.peminjaman_id = tabel_peminjaman.peminjaman_id
            INNER JOIN tabel_anggota
                ON tabel_peminjaman.anggota_id = tabel_anggota.anggota_id";

    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8'>
                <tr>
                    <th>ID Denda</th>
                    <th>ID Peminjaman</th>
                    <th>Nama Anggota</th>
                    <th>Jumlah Denda</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['denda_id']}</td>
                    <td>{$row['peminjaman_id']}</td>
                    <td>{$row['nama_anggota']}</td>
                    <td>Rp " . number_format($row['jumlah_denda'], 0, ',', '.') . "</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada data denda.";
    }

    mysqli_close($koneksi);
    ?>

</body>
</html>
