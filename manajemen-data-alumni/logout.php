<?php
// Mulai session agar data session bisa diakses
session_start();

// Hapus semua variabel yang tersimpan di dalam session
session_unset();

// Hancurkan session sepenuhnya dari server
session_destroy();

// Redirect ke halaman login setelah logout berhasil
header("Location: login.php");
exit; // Hentikan script agar tidak ada kode yang berjalan setelah redirect