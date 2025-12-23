<?php
include 'config.php';


if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];


$query = "SELECT houses.*, categories.nama_kategori 
          FROM houses 
          JOIN categories ON houses.category_id = categories.id_category 
          WHERE id_house = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);


if (!$row) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail - <?= $row['nama_rumah'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50">

    <div class="bg-white p-6 shadow-sm flex justify-between items-center px-10">
        <a href="index.php" class="text-pink-500 font-bold">← Kembali</a>
        <h1 class="font-bold text-gray-800">Detail Rumah</h1>
        <div></div>
    </div>

    <main class="max-w-4xl mx-auto mt-10 p-6">
        <div class="rounded-[40px] overflow-hidden shadow-2xl mb-8">
            <img src="assets/img/<?= $row['foto'] ?>" class="w-full h-[400px] object-cover">
        </div>

        <div class="bg-white p-10 rounded-[40px] shadow-sm">
            <span class="bg-pink-100 text-pink-600 px-4 py-1 rounded-full text-xs font-bold uppercase">
                <?= $row['nama_kategori'] ?>
            </span>
            <h2 class="text-4xl font-bold text-gray-800 mt-4"><?= $row['nama_rumah'] ?></h2>
            <p class="text-gray-400 mt-2 italic">📍 <?= $row['alamat'] ?></p>
            
            <div class="flex items-center justify-between mt-10 pt-10 border-t border-gray-100">
                <div>
                    <p class="text-gray-400 text-sm">Harga Sewa</p>
                    <h3 class="text-3xl font-bold text-pink-500"><?= rupiah($row['harga_per_bulan']) ?> <span class="text-sm text-gray-400 font-normal">/Bulan</span></h3>
                </div>
                <a href="booking.php?id=<?= $row['id_house'] ?>" class="bg-pink-500 text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-pink-200 hover:bg-pink-600 transition">
                    Sewa Sekarang
                </a>
            </div>
        </div>
    </main>

</body>
</html>