<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $buku_id = (int) $_GET['id'];

    $sql = "DELETE FROM buku WHERE buku_id = $buku_id";

    if (mysqli_query($koneksi, $sql)) {
        mysqli_close($koneksi);

        header("Location: buku.php");
        exit();
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        echo "<br><a href='buku.php'>Kembali ke daftar buku</a>";
    }

    mysqli_close($koneksi);
} else {
    echo "ID buku tidak ditemukan.";
}
?>
