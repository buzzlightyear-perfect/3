<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $peminjaman_id = (int) $_GET['id'];

    $sql = "DELETE FROM tabel_peminjaman WHERE peminjaman_id = $peminjaman_id";

    if (mysqli_query($koneksi, $sql)) {
        mysqli_close($koneksi);

        header("Location: peminjaman.php");
        exit();
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        echo "<br><a href='peminjaman.php'>Kembali ke daftar peminjaman</a>";
    }

    mysqli_close($koneksi);
} else {
    echo "ID peminjaman tidak ditemukan.";
}
?>
