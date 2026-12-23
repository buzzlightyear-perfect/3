<?php
// Koneksi ke database
include 'koneksi.php';

// Cek apakah ID anggota ada di URL
if (isset($_GET['id'])) {
    $anggota_id = (int) $_GET['id'];

    // Query untuk menghapus data anggota
    $sql = "DELETE FROM tabel_anggota WHERE anggota_id = $anggota_id";

    if (mysqli_query($koneksi, $sql)) {
        // Menutup koneksi
        mysqli_close($koneksi);

        // Redirect kembali ke halaman anggota.php
        header("Location: anggota.php");
        exit();
    } else {
        // Gagal karena data masih dipakai pada tabel lain (foreign key)
        echo "Terjadi kesalahan: " . mysqli_error($koneksi);
        echo "<br><a href='anggota.php'>Kembali ke daftar anggota</a>";
    }

    // Menutup koneksi
    mysqli_close($koneksi);
} else {
    echo "ID anggota tidak ditemukan.";
}
?>
