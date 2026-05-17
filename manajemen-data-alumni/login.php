<?php
// Mulai session untuk menyimpan data login user
session_start();
// Hubungkan ke database
include 'koneksi.php';

// Proses login hanya jika form dikirim (tombol submit ditekan)
if (isset($_POST['login'])) {

    // Ambil username dan password dari input form
    // ⚠️ Belum ada sanitasi input, rentan SQL Injection
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cari user berdasarkan username di tabel users
    // ⚠️ $username langsung dimasukkan ke query tanpa prepared statement
    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    $user  = mysqli_fetch_assoc($query);

    if ($user) {
        // Verifikasi password input dengan hash yang tersimpan di database
        // password_verify() aman karena membandingkan dengan bcrypt hash
        if (password_verify($password, $user['password'])) {

            // Login berhasil — simpan data user ke session
            $_SESSION['login'] = true;
            $_SESSION['id']    = $user['user_id'];
            $_SESSION['role']  = $user['role'];
            // ⚠️ Username tidak disimpan ke session, padahal dipakai di dashboard
            // Tambahkan: $_SESSION['username'] = $user['username'];

            // Arahkan user ke dashboard sesuai role-nya
            if ($user['role'] == 'superadmin') {
                header("Location: dashboard_superadmin.php");
            } else if ($user['role'] == 'admin') {
                // ⚠️ BUG: admin seharusnya ke dashboard_admin.php
                // tapi malah diarahkan ke dashboard_superadmin.php
                header("Location: dashboard_superadmin.php");
            } else {
                header("Location: dashboard_user.php");
            }
            exit; // Hentikan script setelah redirect

        } else {
            // Password tidak cocok dengan hash di database
            $error = "Password salah!";
        }
    } else {
        // Username tidak ditemukan di database
        $error = "User tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<!-- Halaman login dengan background merah -->
<body class="bg-red-600 flex items-center justify-center min-h-screen">

<!-- Card login dua kolom: kiri (form) dan kanan (branding) -->
<div class="bg-white rounded-2xl shadow-xl w-[900px] flex overflow-hidden">

    <!-- ======================== KOLOM KIRI: FORM LOGIN ======================== -->
    <div class="w-1/2 p-10">

        <!-- Logo dan sambutan -->
        <div class="text-center mb-6">
            <img src="https://cdn-icons-png.flaticon.com/512/5087/5087579.png" class="w-16 mx-auto mb-3">
            <h2 class="text-2xl font-bold">Selamat Datang!</h2>
            <p class="text-gray-500 text-sm">Senang melihatmu kembali 👋</p>
        </div>

        <!-- Pesan error ditampilkan jika login gagal -->
        <?php if (isset($error)) : ?>
            <div class="bg-red-100 text-red-600 p-2 rounded mb-3 text-sm">
                <?= $error; ?>
                <!-- ⚠️ Sebaiknya pakai htmlspecialchars($error) untuk cegah XSS -->
            </div>
        <?php endif; ?>

        <!-- Form login, dikirim ke halaman yang sama (login.php) via POST -->
        <form method="POST" class="space-y-4">

            <div>
                <label class="text-sm text-gray-600">Username</label>
                <input type="text" name="username"
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-400"
                    required>
            </div>

            <div>
                <label class="text-sm text-gray-600">Password</label>
                <input type="password" name="password"
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-400"
                    required>
            </div>

            <!-- Tombol submit, name="login" dipakai untuk isset($_POST['login']) di atas -->
            <button type="submit" name="login"
                class="w-full bg-indigo-700 text-white py-2 rounded-lg hover:bg-indigo-800 transition">
                Masuk
            </button>

        </form>

        <!-- Link ke halaman registrasi -->
        <p class="text-sm text-center mt-4">
            Belum punya akun?
            <a href="register.php" class="text-red-500 font-semibold">Daftar</a>
        </p>

    </div>

    <!-- ======================== KOLOM KANAN: BRANDING ======================== -->
    <!-- Bagian dekoratif berisi logo sekolah dan nama sistem -->
    <div class="w-1/2 bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center">
        <div class="text-center text-white">
            <img src="https://smktelkom-pwt.sch.id/wp-content/uploads/2019/02/logo-telkom-schools-vertikal-749x1024.png"
                 class="w-40 mx-auto mb-4 drop-shadow-lg">
            <h2 class="text-xl font-semibold">Alumni Login</h2>
            <p class="text-sm opacity-80">SMK Telkom Schools</p>
        </div>
    </div>

</div>

</body>
</html>