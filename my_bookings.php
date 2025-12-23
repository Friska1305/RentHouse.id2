<?php 
include 'config.php'; 

if(!isset($_SESSION['id_user'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['id_user'];
$query = "SELECT bookings.*, houses.nama_rumah, houses.foto 
          FROM bookings 
          JOIN houses ON bookings.house_id = houses.id_house 
          WHERE bookings.user_id = '$user_id' 
          ORDER BY id_booking DESC";
$my_bookings = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-pink-50 min-h-screen p-10">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-bold text-gray-800">Riwayat Sewa ✨</h1>
            <a href="index.php" class="text-pink-500 font-bold">← Cari Rumah Lagi</a>
        </div>

        <div class="space-y-6">
            <?php if(mysqli_num_rows($my_bookings) > 0): ?>
                <?php while($b = mysqli_fetch_assoc($my_bookings)): ?>
                    <div class="bg-white p-6 rounded-[32px] shadow-sm flex gap-6 items-center border border-pink-100">
                        <img src="assets/img/<?= $b['foto'] ?>" class="w-32 h-24 object-cover rounded-2xl">
                        <div class="flex-1">
                            <h3 class="font-bold text-lg text-gray-800"><?= $b['nama_rumah'] ?></h3>
                            <p class="text-xs text-gray-400">Tgl Sewa: <?= date('d M Y', strtotime($b['tgl_mulai'])) ?></p>
                            <p class="text-pink-500 font-bold mt-2"><?= rupiah($b['total_bayar']) ?></p>
                        </div>
                        <div class="text-right">
                            <span class="px-4 py-2 rounded-full text-[10px] font-bold uppercase tracking-wider
                                <?= $b['status_bayar'] == 'lunas' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' ?>">
                                <?= $b['status_bayar'] ?>
                            </span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-20 bg-white rounded-[40px]">
                    <p class="text-gray-400 italic text-lg">Kamu belum pernah menyewa properti apapun. 🏡</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>