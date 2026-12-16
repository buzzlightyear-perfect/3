
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori Buku</title>
</head>
<body>

    <h2>Data Kategori Buku</h2>

    <?php
    include 'koneksi.php';

    $sql = "SELECT * FROM kategori_buku";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8'>
                <tr>
                    <th>ID Kategori</th>
                    <th>Nama Kategori</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['kategori_id']}</td>
                    <td>{$row['nama_kategori']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada data kategori.";
    }

    mysqli_close($koneksi);
    ?>

</body>
</html>
