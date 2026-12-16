
<?php

// Menghubungkan ke database
include 'koneksi.php';

// Mengambil seluruh data anggota
$sql = "SELECT * FROM tabel_anggota";
$result = mysqli_query($koneksi, $sql);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
</head>
<body>

    <h2>Data Anggota</h2>

    <?php

    // Mengecek apakah data ditemukan
    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1' cellpadding='8' cellspacing='0'>";

        echo "<tr>
                <th>ID Anggota</th>
                <th>Nama Anggota</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>No HP</th>
              </tr>";

        // Menampilkan seluruh data anggota
        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>
                    <td>" . $row['anggota_id'] . "</td>
                    <td>" . $row['nama_anggota'] . "</td>
                    <td>" . $row['alamat'] . "</td>
                    <td>" . $row['jenis_kelamin'] . "</td>
                    <td>" . $row['no_hp'] . "</td>
                  </tr>";
        }

        echo "</table>";

    } else {
        echo "Tidak ada data yang ditemukan.";
    }

    // Menutup koneksi database
    mysqli_close($koneksi);

    ?>

</body>
</html>
