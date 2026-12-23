<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori Buku</title>
</head>
<body>

    <h2>Data Kategori Buku</h2>

    <a href="tambah_kategori_buku.php"><button>Tambah Kategori Buku</button></a>
    <br><br>

    <?php
    include 'koneksi.php';

    $sql = "SELECT * FROM kategori_buku ORDER BY kategori_id";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>
                <tr>
                    <th>ID Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Action</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['kategori_id'];
            $konfirmasi = "return confirm(\"Apakah Anda yakin ingin menghapus kategori ini?\")";

            echo "<tr>
                    <td>{$row['kategori_id']}</td>
                    <td>{$row['nama_kategori']}</td>
                    <td>
                        <a href='update_kategori_buku.php?id=" . $id . "'>Update</a> |
                        <a href='hapus_kategori_buku.php?id=" . $id . "'
                           onclick='$konfirmasi'>Hapus</a>
                    </td>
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
