<?php 
include '../config.php'; 
cek_admin();


$query = "SELECT bookings.*, houses.nama_rumah, users.nama_lengkap 
          FROM bookings 
          JOIN houses ON bookings.house_id = houses.id_house 
          JOIN users ON bookings.user_id = users.id_user 
          ORDER BY id_booking DESC";
$report = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-pink-50 flex">

    <aside class="w-64 bg-white shadow-xl min-h-screen p-6">
        <img src="../assets/img/logo.png" class="w-16 mx-auto mb-6">
        <nav class="space-y-2">
            <a href="dashboard.php" class="block p-4 text-gray-600 hover:bg-pink-50 rounded-2xl">📊 Dashboard</a>
            <a href="manage_houses.php" class="block p-4 text-gray-600 hover:bg-pink-50 rounded-2xl">🏠 Kelola Rumah</a>
            <a href="report.php" class="block p-4 bg-pink-500 text-white shadow-lg rounded-2xl font-bold">📑 Laporan Sewa</a>
            <a href="../logout.php" class="block p-4 text-red-400 mt-20 font-bold">🚪 Logout</a>
        </nav>
    </aside>

    <main class="flex-1 p-10">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Laporan Transaksi</h1>

        <div class="bg-white rounded-[40px] shadow-sm overflow-hidden border border-pink-100">
            <table class="w-full text-left">
                <thead class="bg-pink-50 text-pink-600 uppercase text-xs font-bold">
                    <tr>
                        <th class="p-6">ID</th>
                        <th class="p-6">Penyewa</th>
                        <th class="p-6">Rumah</th>
                        <th class="p-6">Total</th>
                        <th class="p-6">Status</th>
                        <th class="p-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php while($r = mysqli_fetch_assoc($report)): ?>
                    <tr class="hover:bg-pink-50/20 transition">
                        <td class="p-6 text-gray-400">#0<?= $r['id_booking'] ?></td>
                        <td class="p-6 font-bold text-gray-800"><?= $r['nama_lengkap'] ?></td>
                        <td class="p-6 text-gray-600"><?= $r['nama_rumah'] ?></td>
                        <td class="p-6 font-bold text-pink-500"><?= rupiah($r['total_bayar']) ?></td>
                        <td class="p-6">
                            <span class="px-4 py-1 rounded-full text-[10px] font-bold uppercase 
                                <?= $r['status_bayar'] == 'lunas' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' ?>">
                                <?= $r['status_bayar'] ?>
                            </span>
                        </td>
                        <td class="p-6 text-center">
                            <?php if($r['status_bayar'] == 'pending'): ?>
                                <a href="confirm_booking.php?id=<?= $r['id_booking'] ?>" 
                                   onclick="return confirm('Konfirmasi pembayaran ini?')"
                                   class="bg-pink-500 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-md hover:bg-pink-600">
                                   Konfirmasi Lunas
                                </a>
                            <?php else: ?>
                                <span class="text-green-500 text-xs font-bold italic">✓ Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>