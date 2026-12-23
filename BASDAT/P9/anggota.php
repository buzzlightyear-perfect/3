<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota dengan Filter</title>
</head>
<body>

    <h2>Data Anggota</h2>

    <!-- Form untuk filter jenis kelamin -->
    <form action="anggota.php" method="get">
        Filter Jenis Kelamin:

        <select name="filter">
            <option value="">Semua</option>

            <option value="L" <?php if (isset($_GET['filter']) && $_GET['filter'] == 'L') echo 'selected'; ?>>
                Laki-laki
            </option>

            <option value="P" <?php if (isset($_GET['filter']) && $_GET['filter'] == 'P') echo 'selected'; ?>>
                Perempuan
            </option>
        </select>

        <input type="submit" value="Terapkan Filter">
    </form>

    <br>

    <!-- Tombol Tambah Anggota -->
    <a href="tambah_anggota.php"><button>Tambah Anggota</button></a>

    <br><br>

    <?php
    // Koneksi ke database
    include 'koneksi.php';

    // Mengambil nilai filter dari form
    $filter = isset($_GET['filter']) ? mysqli_real_escape_string($koneksi, $_GET['filter']) : '';

    // Query dasar untuk menampilkan semua data anggota
    $sql = "SELECT * FROM tabel_anggota";

    // Menambahkan filter jenis kelamin jika ada
    if ($filter != '') {
        $sql .= " WHERE jenis_kelamin = '$filter'";
    }

    // Menjalankan query
    $result = mysqli_query($koneksi, $sql);

    // Cek apakah ada data yang ditemukan
    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1' cellpadding='8' cellspacing='0'>";

        echo "<tr>
                <th>ID Anggota</th>
                <th>Nama Anggota</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>No HP</th>
                <th>Action</th>
              </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['anggota_id'];
            $konfirmasi = "return confirm(\"Apakah Anda yakin ingin menghapus anggota ini?\")";


            echo "<tr>
                    <td>" . $row['anggota_id'] . "</td>
                    <td>" . $row['nama_anggota'] . "</td>
                    <td>" . $row['alamat'] . "</td>
                    <td>" . $row['jenis_kelamin'] . "</td>
                    <td>" . $row['no_hp'] . "</td>
                    <td>
                        <a href='update_anggota.php?id=" . $id . "'>Update</a> |
                        <a href='hapus_anggota.php?id=" . $id . "'
                           onclick='$konfirmasi'>Hapus</a>
                    </td>
                  </tr>";
        }

        echo "</table>";

    } else {
        echo "Tidak ada data yang ditemukan.";
    }

    // Menutup koneksi
    mysqli_close($koneksi);
    ?>

</body>
</html>
