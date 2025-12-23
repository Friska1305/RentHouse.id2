<?php 
include 'config.php'; 


if(!isset($_SESSION['id_user'])) { header("Location: login.php"); exit; }


$user_id = $_SESSION['id_user'];
$id_booking = isset($_GET['id']) ? $_GET['id'] : 0;

$query = "SELECT bookings.*, houses.nama_rumah, houses.alamat, users.nama_lengkap 
          FROM bookings 
          JOIN houses ON bookings.house_id = houses.id_house 
          JOIN users ON bookings.user_id = users.id_user
          WHERE bookings.id_booking = '$id_booking' AND bookings.user_id = '$user_id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if(!$data) { echo "<script>alert('Data Tiket Tidak Ditemukan!'); window.location='index.php';</script>"; exit; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tiket Sewa - #<?= $data['id_booking'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .ticket-cut {
            background-image: radial-gradient(circle at 0 50%, transparent 15px, white 15px), 
                              radial-gradient(circle at 100% 50%, transparent 15px, white 15px);
        }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="bg-pink-100 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">
        <div class="bg-white rounded-[40px] shadow-2xl overflow-hidden relative">
            <div class="bg-pink-500 p-8 text-white text-center">
                <div class="flex justify-center mb-3">
                    <img src="assets/img/logo.png" class="h-10 brightness-0 invert">
                </div>
                <h2 class="text-xl font-bold tracking-widest uppercase">E-Ticket Booking</h2>
                <p class="text-xs opacity-70">ID Transaksi: #RS-00<?= $data['id_booking'] ?></p>
            </div>

            <div class="p-8 space-y-6">
                <div class="flex justify-between border-b border-dashed border-gray-200 pb-4">
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">Penyewa</p>
                        <p class="font-bold text-gray-800"><?= $data['nama_lengkap'] ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">Tanggal</p>
                        <p class="font-bold text-gray-800"><?= date('d M Y', strtotime($data['tgl_mulai'])) ?></p>
                    </div>
                </div>

                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">Properti</p>
                    <p class="font-bold text-pink-600 text-lg leading-tight"><?= $data['nama_rumah'] ?></p>
                    <p class="text-[11px] text-gray-400 italic mt-1"><?= $data['alamat'] ?></p>
                </div>

                <div class="bg-pink-50 p-4 rounded-2xl border border-pink-100">
                    <p class="text-[10px] text-pink-400 uppercase font-bold text-center tracking-widest mb-1">Total Pembayaran</p>
                    <p class="text-2xl font-bold text-pink-600 text-center"><?= rupiah($data['total_bayar']) ?></p>
                </div>

                <div class="border-t-2 border-dashed border-gray-100 pt-6">
                    <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest mb-3">Metode Pembayaran (Transfer)</p>
                    <div class="flex items-center gap-4 bg-gray-50 p-3 rounded-xl">
                        <div class="bg-white px-3 py-1 rounded-lg shadow-sm font-bold text-blue-600">BCA</div>
                        <div class="text-sm">
                            <p class="text-gray-400 text-[10px]">A/N RentHouse ID Friska May Wahyu</p>
                            <p class="font-bold text-gray-700">123-456-7890</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-6 text-center border-t border-gray-100">
                <div class="flex flex-col items-center opacity-30 grayscale mb-3">
                    <div class="h-1 w-full bg-black mb-1"></div>
                    <div class="h-1 w-full bg-black flex gap-1">
                        <div class="flex-1 bg-black"></div><div class="flex-1 bg-white"></div><div class="flex-1 bg-black"></div>
                    </div>
                    <p class="text-[8px] mt-1 tracking-[1em]">1010011010110</p>
                </div>
                <p class="text-[9px] text-gray-400">Harap simpan tiket ini sebagai bukti pemesanan sementara.</p>
            </div>
        </div>

        <div class="mt-8 flex gap-4 no-print">
            <button onclick="window.print()" class="flex-1 bg-white text-pink-500 p-4 rounded-2xl font-bold shadow-lg hover:bg-gray-50 transition">
                🖨️ Cetak Tiket
            </button>
            <a href="my_bookings.php" class="flex-1 bg-pink-500 text-white p-4 rounded-2xl font-bold text-center shadow-lg hover:bg-pink-600 transition">
                Selesai
            </a>
        </div>
    </div>

</body>
</html>