<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $petugas_id = (int) $_GET['id'];

    $sql = "DELETE FROM tabel_petugas WHERE petugas_id = $petugas_id";

    if (mysqli_query($koneksi, $sql)) {
        mysqli_close($koneksi);

        header("Location: petugas.php");
        exit();
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        echo "<br><a href='petugas.php'>Kembali ke daftar petugas</a>";
    }

    mysqli_close($koneksi);
} else {
    echo "ID petugas tidak ditemukan.";
}
?>
