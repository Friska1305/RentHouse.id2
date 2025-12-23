<?php 
include '../config.php'; 
cek_admin(); 


$keyword = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_house';

$query = "SELECT houses.*, categories.nama_kategori 
          FROM houses 
          JOIN categories ON houses.category_id = categories.id_category
          WHERE nama_rumah LIKE '%$keyword%'
          ORDER BY $sort DESC";
$houses = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Rumah - RentHouse.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .bg-pink-main { background-color: #FF69B4; }
        .hover-pink:hover { background-color: #ff85c2; }
    </style>
</head>
<body class="bg-pink-50 min-h-screen flex">

    <aside class="w-64 bg-white shadow-xl min-h-screen hidden md:block">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-pink-500 italic">RentHouse.id</h2>
            <p class="text-xs text-gray-400">Admin Dashboard</p>
        </div>
        <nav class="mt-6 px-4 space-y-2">
            <a href="dashboard.php" class="flex items-center p-3 text-gray-600 hover:bg-pink-50 hover:text-pink-500 rounded-xl transition">
                <span class="mr-3">📊</span> Dashboard
            </a>
            <a href="manage_houses.php" class="flex items-center p-3 bg-pink-500 text-white rounded-xl shadow-lg shadow-pink-100">
                <span class="mr-3">🏠</span> Kelola Rumah
            </a>
            <a href="manage_users.php" class="flex items-center p-3 text-gray-600 hover:bg-pink-50 hover:text-pink-500 rounded-xl transition">
                <span class="mr-3">👥</span> Kelola User
            </a>
            <a href="report.php" class="flex items-center p-3 text-gray-600 hover:bg-pink-50 hover:text-pink-500 rounded-xl transition">
                <span class="mr-3">📑</span> Laporan
            </a>
            <div class="pt-10">
                <a href="../logout.php" class="flex items-center p-3 text-red-400 hover:bg-red-50 rounded-xl transition font-medium">
                    <span class="mr-3">🚪</span> Keluar
                </a>
            </div>
        </nav>
        
    </aside>

    <main class="flex-1 p-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Daftar Properti</h1>
                <p class="text-gray-500 text-sm">Tambah, edit, atau hapus data hunian anda.</p>
            </div>
            <a href="add_house.php" class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-pink-200 transition flex items-center">
                <span class="mr-2">+</span> Tambah Rumah
            </a>
        </div>

        <div class="bg-white p-4 rounded-3xl shadow-sm border border-pink-100 mb-8 flex flex-col md:flex-row gap-4 justify-between">
            <form action="" method="GET" class="flex flex-1 gap-2">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">🔍</span>
                    <input type="text" name="search" value="<?= $keyword ?>" placeholder="Cari nama rumah atau lokasi..." 
                           class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-transparent focus:border-pink-300 focus:bg-white rounded-2xl outline-none transition">
                </div>
                <button type="submit" class="bg-pink-100 text-pink-600 px-6 py-3 rounded-2xl font-bold hover:bg-pink-200 transition">Cari</button>
            </form>
            
            <form action="" method="GET" class="flex gap-2">
                <input type="hidden" name="search" value="<?= $keyword ?>">
                <select name="sort" onchange="this.form.submit()" class="bg-gray-50 border border-transparent focus:border-pink-300 p-3 rounded-2xl outline-none text-gray-600">
                    <option value="id_house" <?= $sort == 'id_house' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
                    <option value="harga_per_bulan" <?= $sort == 'harga_per_bulan' ? 'selected' : '' ?>>Urutkan: Harga</option>
                </select>
            </form>
        </div>

        <div class="bg-white rounded-[32px] shadow-sm overflow-hidden border border-pink-50">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-pink-50 text-pink-600">
                        <th class="p-5 font-semibold uppercase text-xs tracking-wider">Foto Properti</th>
                        <th class="p-5 font-semibold uppercase text-xs tracking-wider">Detail Rumah</th>
                        <th class="p-5 font-semibold uppercase text-xs tracking-wider">Kategori</th>
                        <th class="p-5 font-semibold uppercase text-xs tracking-wider">Harga/Bulan</th>
                        <th class="p-5 font-semibold uppercase text-xs tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(mysqli_num_rows($houses) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($houses)): ?>
                        <tr class="hover:bg-pink-50/30 transition">
                            <td class="p-5">
                                <img src="../assets/img/<?= $row['foto'] ?>" class="w-24 h-16 object-cover rounded-2xl shadow-sm border-2 border-white" alt="House">
                            </td>
                            <td class="p-5">
                                <div class="font-bold text-gray-800"><?= $row['nama_rumah'] ?></div>
                                <div class="text-xs text-gray-400 mt-1">📍 <?= substr($row['alamat'], 0, 30) ?>...</div>
                            </td>
                            <td class="p-5">
                                <span class="bg-pink-100 text-pink-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase italic">
                                    <?= $row['nama_kategori'] ?>
                                </span>
                            </td>
                            <td class="p-5">
                                <div class="text-pink-500 font-bold"><?= rupiah($row['harga_per_bulan']) ?></div>
                            </td>
                            <td class="p-5">
                                <div class="flex justify-center gap-2">
                                    <a href="edit_house.php?id=<?= $row['id_house'] ?>" class="bg-blue-50 text-blue-500 p-2 rounded-xl hover:bg-blue-500 hover:text-white transition shadow-sm" title="Edit">
                                        ✏️
                                    </a>
                                    <a href="delete_house.php?id=<?= $row['id_house'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" 
                                       class="bg-red-50 text-red-500 p-2 rounded-xl hover:bg-red-500 hover:text-white transition shadow-sm" title="Hapus">
                                        🗑️
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="p-20 text-center text-gray-400 italic">Data properti tidak ditemukan...</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>