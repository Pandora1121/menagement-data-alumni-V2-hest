<?php
// Mulai session untuk membaca data login
session_start();
// Hubungkan ke database
include 'koneksi.php';

// Cek apakah user sudah login, jika belum redirect ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Proses penyimpanan data hanya jika form dikirim
if (isset($_POST['submit'])) {

    // Ambil data dari input form
    // ⚠️ Tidak ada sanitasi sama sekali, sangat rentan SQL Injection
    $nama     = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan  = $_POST['jurusan'];

    // Insert data alumni baru ke database
    // ⚠️ Kolom pertama diisi '' (string kosong) — sebaiknya pakai NULL
    //    agar auto_increment id_alumni berjalan dengan benar
    // ⚠️ Sebaiknya sebutkan nama kolom secara eksplisit:
    //    INSERT INTO alumni (nama, angkatan, jurusan) VALUES (...)
    mysqli_query($koneksi, "INSERT INTO alumni VALUES ('', '$nama', '$angkatan', '$jurusan')");

    // Redirect ke dashboard sesuai role user yang sedang login
    // ⚠️ $_SESSION['role'] langsung dipakai di URL tanpa validasi
    //    Berbahaya jika role dimanipulasi — tambah whitelist role yang valid
    header("Location: dashboard_" . $_SESSION['role'] . ".php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/tambah.css">
</head>
<body>
    <h2>Tambah Data</h2>

    <!-- Form tambah alumni, dikirim ke halaman yang sama via POST -->
    <form method="POST">

        <!-- ⚠️ Tidak ada atribut required, user bisa submit form kosong -->
        Nama:     <input type="text" name="nama"><br>
        Angkatan: <input type="text" name="angkatan"><br>
        Jurusan:  <input type="text" name="jurusan"><br>

        <!-- Tombol submit, name="submit" dipakai untuk isset($_POST['submit']) -->
        <button type="submit" name="submit">Simpan</button>

    </form>
</body>
</html>