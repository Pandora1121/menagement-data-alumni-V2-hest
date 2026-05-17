<?php
// Tampilkan semua error PHP — berguna saat development
// ⚠️ Matikan di production agar error tidak terekspos ke user
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Hubungkan ke database
include 'koneksi.php';

// Variabel untuk menyimpan pesan dan status hasil registrasi
$message = "";
$status  = "";

// Proses registrasi hanya jika form dikirim
if (isset($_POST['register'])) {

    // Ambil dan sanitasi input dari form
    // mysqli_real_escape_string() mencegah karakter berbahaya masuk ke query
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jurusan  = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);

    // Password tidak di-escape karena langsung di-hash
    // ⚠️ Sebaiknya tetap validasi panjang/format password sebelum di-hash
    $pass = $_POST['password'];

    // Hash password menggunakan bcrypt sebelum disimpan ke database
    // PASSWORD_BCRYPT otomatis menambahkan salt, aman untuk production
    $hashed_pass = password_hash($pass, PASSWORD_BCRYPT);

    // Query 1: Insert user baru ke tabel users
    // Role default = 'user' untuk semua pendaftar baru
    // ⚠️ $nama dipakai sebagai username — tidak ada field username terpisah
    $q_user = "INSERT INTO users (username, password, role) 
               VALUES ('$nama', '$hashed_pass', 'user')";

    if (mysqli_query($koneksi, $q_user)) {

        // Query 2: Insert data alumni ke tabel alumni (jika insert user berhasil)
        // Kedua tabel diisi dalam satu proses registrasi
        $q_alumni = "INSERT INTO alumni (nama, jurusan, angkatan) 
                     VALUES ('$nama', '$jurusan', '$angkatan')";

        if (mysqli_query($koneksi, $q_alumni)) {
            // Kedua query berhasil
            $message = "Registrasi Berhasil!";
            $status  = "success";
        } else {
            // Insert alumni gagal — tampilkan error dari MySQL
            // ⚠️ mysqli_error() sebaiknya tidak ditampilkan langsung ke user di production
            $message = "Error Alumni: " . mysqli_error($koneksi);
            $status  = "error";
        }

    } else {
        // Insert user gagal (misal: username sudah ada / constraint violated)
        $message = "Error Users: " . mysqli_error($koneksi);
        $status  = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<!-- Halaman register dengan background merah, layout terpusat -->
<body class="bg-red-600 flex items-center justify-center min-h-screen">

<!-- Card dua kolom: kiri (form) dan kanan (branding) -->
<div class="bg-white rounded-2xl shadow-xl w-[900px] flex overflow-hidden">

    <!-- ======================== KOLOM KIRI: FORM REGISTRASI ======================== -->
    <div class="w-1/2 p-10">

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold">Daftar Alumni</h2>
            <p class="text-gray-500 text-sm">Buat akun baru</p>
        </div>

        <!-- Tampilkan pesan sukses atau error setelah form disubmit -->
        <!-- Warna kotak menyesuaikan status: hijau = sukses, merah = error -->
        <?php if ($message != ""): ?>
            <div class="mb-4 p-3 rounded text-sm <?= $status == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                <?= $message ?>
                <!-- ⚠️ Sebaiknya pakai htmlspecialchars($message) untuk cegah XSS -->
            </div>
        <?php endif; ?>

        <!-- Form registrasi, dikirim ke halaman yang sama via POST -->
        <form method="POST" class="space-y-4">

            <!-- Input nama lengkap, sekaligus dipakai sebagai username -->
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-400" required>

            <!-- Input password, akan di-hash sebelum disimpan -->
            <input type="password" name="password" placeholder="Password"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-400" required>

            <!-- Dropdown pilihan jurusan (nilai statis, bisa dikembangkan dari database) -->
            <!-- ⚠️ Value "TKJ" tidak konsisten dengan label "Teknik Komputer dan Jaringan" -->
            <select name="jurusan"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-400" required>
                <option value="">Pilih Jurusan</option>
                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                <option value="Animasi">Animasi</option>
                <option value="Teknik Komputer dan Jaringan">TKJ</option>
                <option value="TJAT">TJAT</option>
            </select>

            <!-- Input tahun angkatan, type number untuk validasi otomatis -->
            <input type="number" name="angkatan" placeholder="Angkatan"
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-red-400" required>

            <!-- Tombol submit, name="register" dipakai untuk isset($_POST['register']) -->
            <button type="submit" name="register"
                class="w-full bg-indigo-700 text-white py-2 rounded-lg hover:bg-indigo-800 transition">
                Daftar
            </button>

        </form>

        <!-- Link kembali ke halaman login -->
        <p class="text-sm text-center mt-4">
            Sudah punya akun?
            <a href="login.php" class="text-red-500 font-semibold">Login</a>
        </p>

    </div>

    <!-- ======================== KOLOM KANAN: BRANDING ======================== -->
    <div class="w-1/2 bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center">
        <div class="text-center text-white">
            <img src="https://smktelkom-pwt.sch.id/wp-content/uploads/2019/02/logo-telkom-schools-vertikal-749x1024.png"
                class="w-40 mx-auto mb-4 drop-shadow-lg">
            <h2 class="text-xl font-semibold">PPDB Telkom Schools</h2>
            <p class="text-sm opacity-80">Form Registrasi Alumni</p>
        </div>
    </div>

</div>

</body>
</html>