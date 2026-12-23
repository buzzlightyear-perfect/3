<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku dan Kategori</title>
</head>
<body>

    <h2>Data Buku dan Kategori</h2>

    <a href="tambah_buku.php"><button>Tambah Buku</button></a>
    <br><br>

    <?php
    include 'koneksi.php';

    // Query JOIN untuk menampilkan data buku beserta nama kategorinya
    $sql = "SELECT buku.buku_id, buku.judul_buku, buku.pengarang,
                   buku.tahun_terbit, kategori_buku.nama_kategori
            FROM buku
            INNER JOIN kategori_buku
            ON buku.kategori_id = kategori_buku.kategori_id
            ORDER BY buku.buku_id";

    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>
                <tr>
                    <th>ID Buku</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Tahun Terbit</th>
                    <th>Kategori</th>
                    <th>Action</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['buku_id'];
            $konfirmasi = "return confirm(\"Apakah Anda yakin ingin menghapus buku ini?\")";

            echo "<tr>
                    <td>{$row['buku_id']}</td>
                    <td>{$row['judul_buku']}</td>
                    <td>{$row['pengarang']}</td>
                    <td>{$row['tahun_terbit']}</td>
                    <td>{$row['nama_kategori']}</td>
                    <td>
                        <a href='update_buku.php?id=" . $id . "'>Update</a> |
                        <a href='hapus_buku.php?id=" . $id . "'
                           onclick='$konfirmasi'>Hapus</a>
                    </td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada data buku yang ditemukan.";
    }

    mysqli_close($koneksi);
    ?>

</body>
</html>
