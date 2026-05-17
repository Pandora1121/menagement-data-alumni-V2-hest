<?php
// Mulai session untuk mengakses data login pengguna
session_start();
// Hubungkan ke database
include 'koneksi.php';

// Cek apakah user sudah login, kalau belum redirect ke halaman login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data role dan username dari session
$role     = $_SESSION['role'];
$username = $_SESSION['username'] ?? "Admin";
// Buat inisial dari 2 huruf pertama username (misal: "Ahmad" → "AH")
$initials = strtoupper(substr($username, 0, 2));

// Hanya admin dan superadmin yang boleh akses, selain itu redirect ke dashboard user
if ($role != 'admin' && $role != 'superadmin') {
    header("Location: dashboard_user.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<!-- Judul halaman menyesuaikan role user -->
<title><?= $role == 'superadmin' ? 'Super Admin' : 'Admin' ?> Dashboard</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100 flex">

<!-- ======================== SIDEBAR ======================== -->
<aside class="w-64 min-h-screen flex flex-col justify-between relative">

    <!-- Background foto gedung sekolah -->
    <div class="absolute inset-0 bg-cover bg-center"
        style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585');">
    </div>

    <!-- Overlay merah gelap di atas background agar teks tetap terbaca -->
    <div class="absolute inset-0 bg-red-900/80"></div>

    <!-- Konten sidebar (logo + menu navigasi) -->
    <div class="relative p-5 text-white">

        <!-- Logo dan nama sistem -->
        <div class="flex flex-col items-center text-center mb-8">
            <img src="https://smktelkom-pwt.sch.id/wp-content/uploads/2019/02/logo-telkom-schools-vertikal-749x1024.png"
                 class="w-24 mb-3 drop-shadow-lg">
            <h1 class="font-bold text-lg">INFORMATION</h1>
            <p class="text-sm opacity-80">Alumni</p>
        </div>

        <!-- Menu navigasi -->
        <nav class="space-y-2">

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-home mr-2"></i> Dashboard
            </a>

            <!-- Menu Alumni dengan submenu -->
            <div>
                <a href="#" class="block bg-white/20 px-4 py-2 rounded-lg">
                    <i class="fa fa-user-graduate mr-2"></i> Alumni
                </a>

                <!-- Submenu alumni, item aktif ditandai font-semibold -->
                <div class="ml-6 mt-1 space-y-1 text-sm">
                    <a href="#" class="block hover:underline">Basic Info</a>
                    <a href="#" class="block font-semibold">Alumni Info</a><!-- Halaman aktif saat ini -->
                    <a href="#" class="block hover:underline">Professional Info</a>
                    <!-- Menu Engagement hanya tampil untuk superadmin -->
                    <?php if ($role == 'superadmin'): ?>
                        <a href="#" class="block hover:underline">Engagement</a>
                    <?php endif; ?>
                </div>
            </div>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-briefcase mr-2"></i> Guru
            </a>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-calendar mr-2"></i> Event
            </a>

            <!-- Menu berikut hanya muncul jika role = superadmin -->
            <?php if ($role == 'superadmin'): ?>
                <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                    <i class="fa fa-comments mr-2"></i> Forum
                </a>
                <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                    <i class="fa fa-folder-open mr-2"></i> Resource
                </a>
                <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                    <i class="fa fa-chart-simple mr-2"></i> Report
                </a>
                <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                    <i class="fa fa-users mr-2"></i> Users
                </a>
            <?php endif; ?>

            <a href="#" class="block hover:bg-white/20 px-4 py-2 rounded-lg">
                <i class="fa fa-gear mr-2"></i> Settings
            </a>

        </nav>
    </div>

    <!-- Tombol logout dengan konfirmasi sebelum keluar -->
    <a href="logout.php"
       onclick="return confirm('Keluar?')"
       class="relative m-4 bg-white text-red-600 text-center py-2 rounded-lg font-semibold">
        Logout
    </a>

</aside>

<!-- ======================== KONTEN UTAMA ======================== -->
<main class="flex-1 p-6">

    <!-- Header: search bar + info user yang login -->
    <div class="flex justify-between items-center mb-6">

        <!-- Input pencarian alumni (diproses oleh JavaScript di bawah) -->
        <div class="flex items-center bg-white px-4 py-2 rounded-lg shadow w-[350px]">
            <i class="fa fa-search text-gray-400 mr-2"></i>
            <input type="text" placeholder="Search data alumni..." class="outline-none w-full">
        </div>

        <!-- Tampilkan username dan avatar inisial -->
        <!-- Warna avatar merah untuk superadmin, biru untuk admin biasa -->
        <div class="flex items-center gap-4">
            <span class="font-semibold"><?= htmlspecialchars($username) ?></span>
            <div class="w-10 h-10 <?= $role == 'superadmin' ? 'bg-red-600' : 'bg-blue-500' ?> text-white flex items-center justify-center rounded-full font-bold">
                <?= $initials ?>
            </div>
        </div>

    </div>

    <!-- Judul halaman + badge role + tombol aksi -->
    <div class="flex justify-between items-center mb-4">
        <div>
            <h2 class="text-xl font-bold">Alumni Information</h2>
            <!-- Badge berbeda sesuai role -->
            <?php if ($role == 'superadmin'): ?>
                <span class="text-indigo-600 font-semibold text-sm">Mode Superadmin 🔥</span>
            <?php else: ?>
                <span class="text-blue-500 font-semibold text-sm">Mode Admin</span>
            <?php endif; ?>
        </div>

        <!-- Tombol Import CSV dan tambah alumni baru -->
        <div class="flex gap-2">
            <button class="bg-gray-200 px-4 py-2 rounded-lg text-sm">
                <i class="fa fa-file-csv mr-1"></i> Import CSV
            </button>
            <a href="tambah.php" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                <i class="fa fa-plus mr-1"></i> Add Alumni
            </a>
        </div>
    </div>

    <!-- ======================== TABEL DATA ALUMNI ======================== -->
    <div class="bg-white rounded-xl shadow p-4 overflow-x-auto">

        <table class="w-full text-sm text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2"><input type="checkbox"></th><!-- Checkbox select all (belum difungsikan) -->
                    <th class="p-2">No</th>
                    <th class="p-2">Nama</th>
                    <th class="p-2">Angkatan</th>
                    <th class="p-2">Jurusan</th>
                    <th class="p-2">Status</th>
                    <th class="p-2 text-center">Action</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $no = 1; // Nomor urut baris
            // Query semua data alumni dari database
            $data = mysqli_query($koneksi, "SELECT * FROM alumni");
            while ($d = mysqli_fetch_assoc($data)) {
            ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-2"><input type="checkbox"></td>
                    <td class="p-2"><?= $no++ ?></td>
                    <!-- htmlspecialchars() digunakan untuk mencegah XSS -->
                    <td class="p-2 font-semibold"><?= htmlspecialchars($d['nama']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($d['angkatan']) ?></td>
                    <td class="p-2"><?= htmlspecialchars($d['jurusan']) ?></td>
                    <td class="p-2">
                        <!-- Status selalu tampil "Saved" (bisa dikembangkan dinamis) -->
                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">
                            Saved
                        </span>
                    </td>
                    <td class="p-2 text-center space-x-2">
                        <!-- Tombol lihat detail -->
                        <a href="#" class="text-blue-500"><i class="fa fa-eye"></i></a>
                        <!-- Tombol edit, mengirim id_alumni via query string -->
                        <a href="edit.php?id=<?= $d['id_alumni'] ?>" class="text-yellow-500"><i class="fa fa-pen"></i></a>

                        <!-- Tombol hapus hanya muncul untuk superadmin -->
                        <?php if ($role == 'superadmin'): ?>
                            <a href="delete.php?id=<?= $d['id_alumni'] ?>"
                               onclick="return confirm('Hapus?')"
                               class="text-red-500">
                               <i class="fa fa-trash"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>

        <!-- Tampilkan total jumlah alumni dari hasil query -->
        <div class="mt-4 text-sm text-gray-500">
            Total: <?= mysqli_num_rows($data) ?> alumni
        </div>

    </div>

</main>

<script>
// ======================== FITUR SEARCH REAL-TIME ========================
const searchInput = document.querySelector('input[type="text"]');
const rows = document.querySelectorAll("tbody tr");

// Event listener: setiap kali user mengetik, filter baris tabel
searchInput.addEventListener("keyup", function () {
    const value = this.value.toLowerCase(); // Ubah input ke huruf kecil agar tidak case-sensitive

    rows.forEach(row => {
        // Ambil teks dari kolom Nama, Angkatan, dan Jurusan
        const nama     = row.children[2].textContent.toLowerCase();
        const angkatan = row.children[3].textContent.toLowerCase();
        const jurusan  = row.children[4].textContent.toLowerCase();

        // Tampilkan baris jika salah satu kolom cocok, sembunyikan jika tidak
        if (nama.includes(value) || angkatan.includes(value) || jurusan.includes(value)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>