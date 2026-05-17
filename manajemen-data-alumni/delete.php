<?php
// Mulai session untuk membaca data login
session_start();
// Hubungkan ke database
include 'koneksi.php';

// Proteksi ganda:
// 1. Cek apakah user sudah login
// 2. Cek apakah role-nya superadmin
// Jika salah satu tidak terpenuhi, redirect ke dashboard admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'superadmin') {
    header("Location: dashboard_admin.php");
    exit;
}

// Ambil id alumni yang akan dihapus dari query string URL
// Contoh URL: delete.php?id=5
$id = $_GET['id'];

// Jalankan query DELETE berdasarkan id_alumni
// ⚠️ PERHATIAN: Rentan SQL Injection karena $id langsung dimasukkan ke query
// Sebaiknya gunakan prepared statement:
//   $stmt = mysqli_prepare($koneksi, "DELETE FROM alumni WHERE id_alumni = ?");
//   mysqli_stmt_bind_param($stmt, "i", $id);
//   mysqli_stmt_execute($stmt);
mysqli_query($koneksi, "DELETE FROM alumni WHERE id_alumni='$id'");

// Setelah berhasil dihapus, kembali ke halaman dashboard superadmin
header("Location: dashboard_superadmin.php");