<?php
include 'config.php';

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    
    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($check_email) > 0) {
        $error_msg = "Email sudah terdaftar! Gunakan email lain.";
    } elseif ($pass !== $confirm_pass) {
        $error_msg = "Konfirmasi password tidak sesuai!";
    } else {
        
        $password_hashed = password_hash($pass, PASSWORD_DEFAULT);
        $role = 'user'; // Default pendaftar adalah user/penyewa

        $query = "INSERT INTO users (nama_lengkap, email, password, no_hp, role) 
                  VALUES ('$nama', '$email', '$password_hashed', '$hp', '$role')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi Berhasil! Silahkan Login.'); window.location='login.php';</script>";
        } else {
            $error_msg = "Terjadi kesalahan saat mendaftar.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - RentHouse.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-[40px] shadow-2xl p-10 border-b-8 border-pink-500">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-pink-600">Daftar Akun</h2>
            <p class="text-gray-400 text-sm mt-2">Bergabunglah dengan RentHouse.id</p>
        </div>

        <?php if(isset($error_msg)) : ?>
            <div class="bg-red-100 text-red-600 p-3 rounded-2xl text-xs mb-6 text-center font-medium">
                <?= $error_msg ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" 
                       class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white" required>
            </div>
            <div>
                <input type="email" name="email" placeholder="Alamat Email" 
                       class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white" required>
            </div>
            <div>
                <input type="text" name="no_hp" placeholder="Nomor WhatsApp (Aktif)" 
                       class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white" required>
            </div>
            <div>
                <input type="password" name="password" placeholder="Buat Password" 
                       class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white" required>
            </div>
            <div>
                <input type="password" name="confirm_password" placeholder="Konfirmasi Password" 
                       class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white" required>
            </div>

            <button type="submit" name="register" 
                    class="w-full bg-pink-500 text-white p-4 rounded-2xl font-bold hover:bg-pink-600 transition shadow-lg shadow-pink-200 uppercase tracking-wider">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center mt-8 text-sm text-gray-500">
            Sudah punya akun? <a href="login.php" class="text-pink-600 font-bold hover:underline">Masuk di sini</a>
        </p>
    </div>
</body>
</html>