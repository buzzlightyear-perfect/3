
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Petugas</title>
</head>
<body>

    <h2>Data Petugas</h2>

    <?php
    include 'koneksi.php';

    $sql = "SELECT * FROM table_petugas";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8'>
                <tr>
                    <th>ID Petugas</th>
                    <th>Nama Petugas</th>
                    <th>Jenis Kelamin</th>
                    <th>No HP</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['petugas_id']}</td>
                    <td>{$row['nama_petugas']}</td>
                    <td>{$row['jenis_kelamin']}</td>
                    <td>{$row['no_hp']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada data petugas.";
    }

    mysqli_close($koneksi);
    ?>

</body>
</html>
