<?php
/**
 * Konfigurasi Database dan Konstanta Aplikasi
 */

// Konfigurasi Database MySQL
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Ganti dengan username MySQL Anda
define('DB_PASSWORD', ''); // Ganti dengan password MySQL Anda
define('DB_NAME', 'todolist_app'); // Ganti dengan nama database Anda

// Konstanta Aplikasi
define('APP_NAME', 'Aplikasi To-Do List MySQL');

// Konstanta Status Tugas
define('STATUS_BELUM', 'belum');
define('STATUS_PROSES', 'proses');
define('STATUS_SELESAI', 'selesai');

// Konstanta Pesan
define('MSG_ADD_SUCCESS', 'Tugas berhasil ditambahkan.');
define('MSG_UPDATE_SUCCESS', 'Tugas berhasil diperbarui.');
define('MSG_DELETE_SUCCESS', 'Tugas berhasil dihapus.');
define('MSG_ERROR', 'Terjadi kesalahan pada operasi database.');

// ============================================
// Koneksi Database
// ============================================

// Membuat koneksi
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if ($conn === false) {
    die("ERROR: Tidak dapat terhubung ke database. " . mysqli_connect_error());
}

// Fungsi untuk menutup koneksi di akhir skrip
register_shutdown_function(function () use ($conn) {
    if (isset($conn) && $conn) {
        mysqli_close($conn);
    }
});

?>