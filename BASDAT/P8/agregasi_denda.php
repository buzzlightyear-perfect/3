
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Agregasi Data Denda</title>
</head>
<body>

    <h2>Agregasi Data Denda</h2>

    <?php
    include 'koneksi.php';

    // Query agregasi tabel denda
    $sql = "SELECT
                COUNT(*) AS jumlah_data,
                SUM(jumlah_denda) AS total_denda,
                AVG(jumlah_denda) AS rata_rata,
                MAX(jumlah_denda) AS denda_terbesar,
                MIN(jumlah_denda) AS denda_terkecil
            FROM tabel_dneda";

    $result = mysqli_query($koneksi, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);

        echo "<table border='1' cellpadding='8'>
                <tr>
                    <th>Keterangan</th>
                    <th>Hasil</th>
                </tr>
                <tr>
                    <td>Jumlah Data Denda</td>
                    <td>{$row['jumlah_data']}</td>
                </tr>
                <tr>
                    <td>Total Denda</td>
                    <td>Rp " . number_format($row['total_denda'], 0, ',', '.') . "</td>
                </tr>
                <tr>
                    <td>Rata-rata Denda</td>
                    <td>Rp " . number_format($row['rata_rata'], 0, ',', '.') . "</td>
                </tr>
                <tr>
                    <td>Denda Terbesar</td>
                    <td>Rp " . number_format($row['denda_terbesar'], 0, ',', '.') . "</td>
                </tr>
                <tr>
                    <td>Denda Terkecil</td>
                    <td>Rp " . number_format($row['denda_terkecil'], 0, ',', '.') . "</td>
                </tr>
              </table>";
    } else {
        echo "Query gagal: " . mysqli_error($koneksi);
    }

    mysqli_close($koneksi);
    ?>

</body>
</html>
