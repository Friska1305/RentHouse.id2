<?php 
include '../config.php'; 
cek_admin();


$users = mysqli_query($conn, "SELECT * FROM users WHERE role != 'admin' ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - RentHouse.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-pink-50 min-h-screen flex">

    <aside class="w-64 bg-white shadow-xl min-h-screen hidden md:block">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-pink-500 italic">RentHouse.id</h2>
            <p class="text-xs text-gray-400">Admin Dashboard</p>
        </div>
        <nav class="mt-6 px-4 space-y-2 text-sm">
            <a href="dashboard.php" class="flex items-center p-3 text-gray-600 hover:bg-pink-50 hover:text-pink-500 rounded-xl transition">
                <span class="mr-3">📊</span> Dashboard
            </a>
            <a href="manage_houses.php" class="flex items-center p-3 text-gray-600 hover:bg-pink-50 hover:text-pink-500 rounded-xl transition">
                <span class="mr-3">🏠</span> Kelola Rumah
            </a>
            <a href="manage_users.php" class="flex items-center p-3 bg-pink-500 text-white rounded-xl shadow-lg shadow-pink-100 font-bold">
                <span class="mr-3">👥</span> Kelola User
            </a>
            <a href="report.php" class="flex items-center p-3 text-gray-600 hover:bg-pink-50 hover:text-pink-500 rounded-xl transition">
                <span class="mr-3">📑</span> Laporan
            </a>
            <div class="pt-10">
                <a href="../logout.php" class="flex items-center p-3 text-red-400 hover:bg-red-50 rounded-xl transition font-bold">
                    <span class="mr-3">🚪</span> Logout
                </a>
            </div>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h1>
            <p class="text-gray-500 text-sm">Daftar akun penyewa yang terdaftar di sistem.</p>
        </div>

        <div class="bg-white rounded-[32px] shadow-sm overflow-hidden border border-pink-100">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-pink-50 text-pink-600">
                        <th class="p-5 font-bold uppercase text-xs tracking-wider">Nama Lengkap</th>
                        <th class="p-5 font-bold uppercase text-xs tracking-wider">Email</th>
                        <th class="p-5 font-bold uppercase text-xs tracking-wider">No. HP</th>
                        <th class="p-5 font-bold uppercase text-xs tracking-wider text-center">Status</th>
                        <th class="p-5 font-bold uppercase text-xs tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    <?php if(mysqli_num_rows($users) > 0): ?>
                        <?php while($u = mysqli_fetch_assoc($users)): ?>
                        <tr class="hover:bg-pink-50/30 transition">
                            <td class="p-5">
                                <div class="font-bold text-gray-800"><?= $u['nama_lengkap'] ?></div>
                                <div class="text-xs text-gray-400 lowercase italic">UID: #0<?= $u['id_user'] ?></div>
                            </td>
                            <td class="p-5 text-gray-600 font-medium"><?= $u['email'] ?></td>
                            <td class="p-5 text-gray-600"><?= $u['no_hp'] ?></td>
                            <td class="p-5 text-center">
                                <span class="bg-green-100 text-green-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase">Aktif</span>
                            </td>
                            <td class="p-5">
                                <div class="flex justify-center">
                                    <button onclick="alert('Fitur blokir segera hadir')" class="bg-red-50 text-red-500 px-4 py-2 rounded-xl hover:bg-red-500 hover:text-white transition font-bold text-xs shadow-sm">
                                        Blokir User
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="p-20 text-center text-gray-400 italic">Belum ada penyewa yang terdaftar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>