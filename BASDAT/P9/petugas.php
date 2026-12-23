<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas</title>
</head>
<body>

    <h2>Data Petugas</h2>

    <a href="tambah_petugas.php"><button>Tambah Petugas</button></a>
    <br><br>

    <?php
    include 'koneksi.php';

    $sql = "SELECT * FROM tabel_petugas ORDER BY petugas_id";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>
                <tr>
                    <th>ID Petugas</th>
                    <th>Nama Petugas</th>
                    <th>Jenis Kelamin</th>
                    <th>No HP</th>
                    <th>Action</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['petugas_id'];
            $konfirmasi = "return confirm(\"Apakah Anda yakin ingin menghapus petugas ini?\")";

            echo "<tr>
                    <td>{$row['petugas_id']}</td>
                    <td>{$row['nama_petugas']}</td>
                    <td>{$row['jenis_kelamin']}</td>
                    <td>{$row['no_hp']}</td>
                    <td>
                        <a href='update_petugas.php?id=" . $id . "'>Update</a> |
                        <a href='hapus_petugas.php?id=" . $id . "'
                           onclick='$konfirmasi'>Hapus</a>
                    </td>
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
