<?php

// Menonaktifkan mode exception mysqli agar kegagalan query ditangani
// secara eksplisit menggunakan mysqli_error() seperti pada modul.
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect(
    "127.0.0.1",
    "root",
    "root123",
    "db_perpustakaan"
);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>
