<?php 
include '../config.php'; 
cek_admin();

$res_rumah = mysqli_query($conn, "SELECT COUNT(*) as total FROM houses");
$total_rumah = mysqli_fetch_assoc($res_rumah)['total'];

$res_user = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'");
$total_user = mysqli_fetch_assoc($res_user)['total'];

$res_income = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM bookings WHERE status_bayar='lunas'");
$income = mysqli_fetch_assoc($res_income)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-pink-50 min-h-screen flex">
    <aside class="w-64 bg-white shadow-xl min-h-screen hidden md:block p-6">
        <h2 class="text-2xl font-bold text-pink-500 italic mb-10">RentHouse.id</h2>
        <nav class="space-y-4">
            <a href="dashboard.php" class="block p-3 bg-pink-500 text-white rounded-xl shadow-lg shadow-pink-100">📊 Dashboard</a>
            <a href="manage_houses.php" class="block p-3 text-gray-600 hover:bg-pink-50 rounded-xl transition">🏠 Kelola Rumah</a>
            <a href="manage_users.php" class="block p-3 text-gray-600 hover:bg-pink-50 rounded-xl transition">👥 Kelola User</a>
            <a href="report.php" class="block p-3 text-gray-600 hover:bg-pink-50 rounded-xl transition">📑 Laporan</a>
            <a href="../logout.php" class="block p-3 text-red-400 font-bold mt-10">🚪 Keluar</a>
        </nav>
        
    </aside>

    <main class="flex-1 p-10">
        <header class="mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Halo, Admin! ✨</h1>
            <p class="text-gray-500">Berikut adalah ringkasan bisnis RentHouse.id hari ini.</p>
        </header>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-[32px] shadow-sm border-b-8 border-pink-500 hover:scale-105 transition transform">
                <div class="text-pink-500 text-4xl mb-4">🏠</div>
                <p class="text-gray-400 font-medium">Total Properti</p>
                <h3 class="text-4xl font-bold text-gray-800"><?= $total_rumah ?> <span class="text-sm font-normal">Unit</span></h3>
            </div>
            <div class="bg-white p-8 rounded-[32px] shadow-sm border-b-8 border-blue-400 hover:scale-105 transition transform">
                <div class="text-blue-400 text-4xl mb-4">👥</div>
                <p class="text-gray-400 font-medium">Penyewa Aktif</p>
                <h3 class="text-4xl font-bold text-gray-800"><?= $total_user ?> <span class="text-sm font-normal">Orang</span></h3>
            </div>
            <div class="bg-white p-8 rounded-[32px] shadow-sm border-b-8 border-green-400 hover:scale-105 transition transform">
                <div class="text-green-400 text-4xl mb-4">💰</div>
                <p class="text-gray-400 font-medium">Total Pendapatan</p>
                <h3 class="text-3xl font-bold text-gray-800"><?= rupiah($income ?? 0) ?></h3>
            </div>
        </div>

        <div class="mt-12 bg-white p-10 rounded-[40px] shadow-sm">
            <h2 class="text-xl font-bold mb-4 text-gray-800 text-center">Tips Admin 🌸</h2>
            <p class="text-gray-500 text-center italic">"Jangan lupa untuk selalu mengecek bukti transfer penyewa sebelum merubah status booking menjadi Lunas ya!"</p>
        </div>
    </main>
</body>
</html>