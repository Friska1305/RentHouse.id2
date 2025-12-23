<?php 
include 'config.php'; 


if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query);


if (isset($_POST['update_profile'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    
    $update = mysqli_query($conn, "UPDATE users SET nama_lengkap = '$nama', no_hp = '$no_hp' WHERE id_user = '$id_user'");
    
    if ($update) {
        $_SESSION['nama_lengkap'] = $nama; // Update session nama agar di header berubah
        echo "<script>alert('Profil berhasil diperbarui!'); window.location='profile.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - RentHouse.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-pink-50 min-h-screen">

    <nav class="bg-white p-6 shadow-sm flex justify-between items-center px-10">
        <a href="index.php" class="text-pink-500 font-bold flex items-center">
            <span class="mr-2">←</span> Kembali ke Home
        </a>
        <div class="flex items-center gap-2">
            <img src="assets/img/logo.png" alt="Logo" class="h-8">
            <span class="font-bold text-gray-800">RentHouse.id</span>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto mt-12 p-6">
        <div class="bg-white rounded-[40px] shadow-xl overflow-hidden border-b-8 border-pink-500">
            <div class="bg-pink-500 p-10 text-center text-white relative">
                <div class="w-24 h-24 bg-white rounded-full mx-auto mb-4 flex items-center justify-center text-4xl shadow-lg">
                    👤
                </div>
                <h2 class="text-2xl font-bold"><?= $user['nama_lengkap'] ?></h2>
                <p class="opacity-80 text-sm">Member RentHouse.id</p>
            </div>

            <form action="" method="POST" class="p-10 space-y-6">
                <div>
                    <label class="text-xs font-bold text-pink-400 uppercase tracking-widest ml-1">Alamat Email</label>
                    <input type="email" value="<?= $user['email'] ?>" disabled 
                           class="w-full mt-2 p-4 bg-gray-50 border border-gray-100 rounded-2xl text-gray-400 cursor-not-allowed">
                    <p class="text-[10px] text-gray-400 mt-1 italic">*Email tidak dapat diubah untuk keamanan akun.</p>
                </div>

                <div>
                    <label class="text-xs font-bold text-pink-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?= $user['nama_lengkap'] ?>" required
                           class="w-full mt-2 p-4 bg-gray-100 border border-pink-50 rounded-2xl focus:bg-white focus:border-pink-500 outline-none transition">
                </div>

                <div>
                    <label class="text-xs font-bold text-pink-400 uppercase tracking-widest ml-1">Nomor WhatsApp</label>
                    <input type="text" name="no_hp" value="<?= $user['no_hp'] ?>" required
                           class="w-full mt-2 p-4 bg-gray-100 border border-pink-50 rounded-2xl focus:bg-white focus:border-pink-500 outline-none transition">
                </div>

                <div class="pt-4 flex gap-4">
                    <button type="submit" name="update_profile" 
                            class="flex-1 bg-pink-500 text-white p-4 rounded-2xl font-bold hover:bg-pink-600 transition shadow-lg shadow-pink-100">
                        Simpan Perubahan
                    </button>
                    <a href="logout.php" class="p-4 bg-red-50 text-red-500 rounded-2xl font-bold hover:bg-red-500 hover:text-white transition">
                        Keluar
                    </a>
                </div>
            </form>
        </div>

        <p class="text-center mt-8 text-gray-400 text-xs tracking-widest">
            &copy; 2025 RENTHOUSE.ID - STUDI KASUS FRISKA
        </p>
    </main>

</body>
</html>