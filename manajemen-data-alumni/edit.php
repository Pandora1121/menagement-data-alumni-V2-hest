<?php
// Mulai session untuk membaca data login
session_start();
// Hubungkan ke database
include 'koneksi.php';

// Proteksi akses:
// Hanya role 'admin' atau 'superadmin' yang boleh masuk
// ⚠️ Catatan: kondisi ini perlu tanda kurung agar logika AND/OR tidak ambigu
// Sebaiknya: (!isset(...)) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin')
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin' && $_SESSION['role'] != 'superadmin') {
    header("Location: dashboard_user.php");
    exit;
}

// Ambil id alumni dari query string URL
// Contoh: edit.php?id=3
// ⚠️ Rentan SQL Injection, belum ada validasi
$id = $_GET['id'];

// Query data alumni berdasarkan id untuk mengisi form edit
$data = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'");
// Ambil satu baris hasil query sebagai array
$d = mysqli_fetch_array($data);

// Proses form hanya jika tombol submit ditekan (method POST)
if (isset($_POST['submit'])) {
    // Ambil data baru dari input form
    // ⚠️ Belum ada sanitasi/validasi input, rentan SQL Injection & XSS
    $nama     = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan  = $_POST['jurusan'];

    // Jalankan query UPDATE untuk memperbarui data alumni
    // ⚠️ Variabel langsung dimasukkan ke query tanpa prepared statement
    mysqli_query($koneksi, "UPDATE alumni SET 
        nama='$nama',
        angkatan='$angkatan',
        jurusan='$jurusan'
        WHERE id_alumni='$id'
    ");

    // Setelah berhasil update, redirect kembali ke dashboard admin
    header("Location: dashboard_admin.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/edit.css">
</head>
<body>
    <h2>Edit Data</h2>

    <!-- Form edit alumni, method POST ke halaman yang sama (edit.php?id=...) -->
    <form method="POST">

        <!-- Value diisi otomatis dari data lama yang diambil dari database -->
        <!-- ⚠️ Belum pakai htmlspecialchars(), rentan XSS -->
        Nama:     <input type="text" name="nama"     value="<?= $d['nama'] ?>"><br>
        Angkatan: <input type="text" name="angkatan" value="<?= $d['angkatan'] ?>"><br>
        Jurusan:  <input type="text" name="jurusan"  value="<?= $d['jurusan'] ?>"><br>

        <!-- Tombol submit, name="submit" dipakai sebagai penanda isset($_POST['submit']) di atas -->
        <button type="submit" name="submit">Update</button>

    </form>
</body>
</html>