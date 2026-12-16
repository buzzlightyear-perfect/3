
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku dan Kategori</title>
</head>
<body>

    <h2>Data Buku dan Kategori</h2>

    <?php

    // Menghubungkan ke database
    include 'koneksi.php';

    // Query JOIN untuk menampilkan data buku dan kategori
    $sql = "SELECT buku.buku_id, buku.judul_buku, buku.pengarang,
                   buku.tahun_terbit, kategori_buku.nama_kategori
            FROM buku
            INNER JOIN kategori_buku
            ON buku.kategori_id = kategori_buku.kategori_id";

    // Menjalankan query
    $result = mysqli_query($koneksi, $sql);

    // Mengecek apakah data ditemukan
    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1' cellpadding='8' cellspacing='0'>";

        echo "<tr>
                <th>ID Buku</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Tahun Terbit</th>
                <th>Kategori</th>
              </tr>";

        // Menampilkan data buku
        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>
                    <td>" . $row['buku_id'] . "</td>
                    <td>" . $row['judul_buku'] . "</td>
                    <td>" . $row['pengarang'] . "</td>
                    <td>" . $row['tahun_terbit'] . "</td>
                    <td>" . $row['nama_kategori'] . "</td>
                  </tr>";
        }

        echo "</table>";

    } else {
        echo "Tidak ada data buku yang ditemukan.";
    }

    // Menutup koneksi database
    mysqli_close($koneksi);

    ?>

</body>
</html>
