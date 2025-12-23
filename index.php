<?php
include 'config.php';


$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_house';

$query = "SELECT houses.*, categories.nama_kategori 
          FROM houses 
          JOIN categories ON houses.category_id = categories.id_category
          WHERE nama_rumah LIKE '%$search%' OR alamat LIKE '%$search%'
          ORDER BY ";

if($sort == 'termurah') { $query .= "harga_per_bulan ASC"; }
else if($sort == 'termahal') { $query .= "harga_per_bulan DESC"; }
else { $query .= "id_house DESC"; }

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RentHouse.id - Hunian Nyaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-white">

    <nav class="flex justify-between items-center px-10 py-6 bg-white sticky top-0 z-50 shadow-sm">
        <div class="flex items-center gap-3">
        <img src="assets/img/logo.png" alt="Logo" class="h-12 w-auto">
        <h1 class="text-2xl font-bold text-pink-500 italic">RentHouse.id</h1>
    </div>
        <div class="space-x-8 font-medium text-gray-600">
            <a href="index.php" class="hover:text-pink-500">Home</a>
            <a href="#properti" class="hover:text-pink-500">Cari Hunian</a>
            <a href="my_bookings.php" class="text-gray-600 hover:text-pink-500 font-medium">Sewa Saya</a>
            <?php if(isset($_SESSION['login'])): ?>
                <a href="<?= $_SESSION['role'] == 'admin' ? 'admin/dashboard.php' : 'profile.php' ?>" class="bg-pink-100 text-pink-600 px-6 py-2 rounded-full">Dashboard</a>
                <a href="logout.php" class="text-red-400">Keluar</a>
            <?php else: ?>
                <a href="login.php" class="bg-pink-500 text-white px-8 py-3 rounded-full shadow-lg shadow-pink-200 hover:bg-pink-600 transition">Login</a>
            <?php endif; ?>
        </div>
        
    </nav>

    <header class="bg-pink-50 py-20 px-10 text-center">
        <h2 class="text-5xl font-bold text-gray-800 mb-4">Temukan Hunian <span class="text-pink-500 italic">Impianmu</span></h2>
        <p class="text-gray-500 mb-10 max-w-xl mx-auto text-lg">Ribuan kos, kontrakan, dan apartemen dengan fasilitas terbaik di seluruh Indonesia.</p>
        
        <form action="" method="GET" class="max-w-3xl mx-auto flex gap-2 p-2 bg-white rounded-2xl shadow-xl border-2 border-pink-100">
            <input type="text" name="q" value="<?= $search ?>" placeholder="Masukkan lokasi atau nama kos..." class="flex-1 p-4 outline-none text-gray-600">
            <button type="submit" class="bg-pink-500 text-white px-10 py-4 rounded-xl font-bold">Cari Sekarang</button>
        </form>
    </header>

    <section id="properti" class="p-10 lg:px-20">
        <div class="flex justify-between items-center mb-10">
            <h3 class="text-2xl font-bold text-gray-800 border-l-8 border-pink-500 pl-4">Rekomendasi Hunian</h3>
            
            <form method="GET" class="flex gap-4 items-center">
                <input type="hidden" name="q" value="<?= $search ?>">
                <label class="text-sm text-gray-400">Urutkan:</label>
                <select name="sort" onchange="this.form.submit()" class="bg-gray-50 border p-2 rounded-lg text-sm outline-pink-500">
                    <option value="terbaru" <?= $sort == 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="termurah" <?= $sort == 'termurah' ? 'selected' : '' ?>>Harga Terendah</option>
                    <option value="termahal" <?= $sort == 'termahal' ? 'selected' : '' ?>>Harga Tertinggi</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="group bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-2xl transition duration-300 border border-gray-100">
                    <div class="relative">
                        <img src="assets/img/<?= $row['foto'] ?>" alt="House" class="w-full h-56 object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-4 left-4 bg-pink-500 text-white text-xs px-4 py-1 rounded-full uppercase font-bold"><?= $row['nama_kategori'] ?></span>
                    </div>
                    <div class="p-6">
                        <h4 class="text-xl font-bold text-gray-800 mb-2"><?= $row['nama_rumah'] ?></h4>
                        <p class="text-gray-400 text-sm mb-4">📍 <?= $row['alamat'] ?></p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-pink-600 font-bold text-xl"><?= rupiah($row['harga_per_bulan']) ?></span>
                                <span class="text-gray-400 text-xs">/Bulan</span>
                            </div>
                            <a href="detail.php?id=<?= $row['id_house'] ?>" class="bg-pink-100 p-3 rounded-xl text-pink-600 hover:bg-pink-500 hover:text-white transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-20">
                    <p class="text-gray-400 italic text-xl">Yah, hunian yang kamu cari belum tersedia...</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="bg-gray-900 text-white p-10 mt-20 text-center">
        <p class="opacity-50 text-sm">&copy; 2025 RentHouse.id Friska May Wahyu - UTS Web Programming. Semua Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>