<?php
// Konfigurasi koneksi database
$host = "localhost";  // Server database (default localhost untuk lokal)
$user = "root";       // Username database (default XAMPP)
$pass = "";           // Password database (kosong = default XAMPP)
$db   = "db_alumni";  // Nama database yang digunakan

// Buat koneksi ke MySQL menggunakan MySQLi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
// Jika gagal, hentikan script dan tampilkan pesan error
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}