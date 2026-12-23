<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman</title>
</head>
<body>

    <h2>Data Peminjaman Buku</h2>

    <a href="tambah_peminjaman.php"><button>Tambah Peminjaman</button></a>
    <br><br>

    <?php
    include 'koneksi.php';

    // Query JOIN data peminjaman
    $sql = "SELECT
                tabel_peminjaman.peminjaman_id,
                tabel_anggota.nama_anggota,
                buku.judul_buku,
                tabel_petugas.nama_petugas,
                tabel_peminjaman.tanggal_peminjaman,
                tabel_peminjaman.tanggal_pengembalian
            FROM tabel_peminjaman
            INNER JOIN tabel_anggota
                ON tabel_peminjaman.anggota_id = tabel_anggota.anggota_id
            INNER JOIN buku
                ON tabel_peminjaman.buku_id = buku.buku_id
            INNER JOIN tabel_petugas
                ON tabel_peminjaman.petugas_id = tabel_petugas.petugas_id
            ORDER BY tabel_peminjaman.peminjaman_id";

    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0'>
                <tr>
                    <th>ID Peminjaman</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Nama Petugas</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Action</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['peminjaman_id'];
            $konfirmasi = "return confirm(\"Apakah Anda yakin ingin menghapus data peminjaman ini?\")";

            echo "<tr>
                    <td>{$row['peminjaman_id']}</td>
                    <td>{$row['nama_anggota']}</td>
                    <td>{$row['judul_buku']}</td>
                    <td>{$row['nama_petugas']}</td>
                    <td>{$row['tanggal_peminjaman']}</td>
                    <td>{$row['tanggal_pengembalian']}</td>
                    <td>
                        <a href='update_peminjaman.php?id=" . $id . "'>Update</a> |
                        <a href='hapus_peminjaman.php?id=" . $id . "'
                           onclick='$konfirmasi'>Hapus</a>
                    </td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "Tidak ada data peminjaman.";
    }

    mysqli_close($koneksi);
    ?>

</body>
</html>
