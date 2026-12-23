<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $kategori_id = (int) $_GET['id'];

    $sql = "DELETE FROM kategori_buku WHERE kategori_id = $kategori_id";

    if (mysqli_query($koneksi, $sql)) {
        mysqli_close($koneksi);

        header("Location: kategori_buku.php");
        exit();
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        echo "<br><a href='kategori_buku.php'>Kembali ke daftar kategori</a>";
    }

    mysqli_close($koneksi);
} else {
    echo "ID kategori tidak ditemukan.";
}
?>
