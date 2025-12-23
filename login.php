<?php
include 'config.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        // Cek password (Gunakan password_verify jika di-hash, atau cek string biasa jika belum)
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['nama'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-pink-50 font-[Poppins] flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-10 border-b-8 border-pink-500">
        <h2 class="text-3xl font-bold text-pink-600 text-center mb-2">RentHouse.id</h2>
        <p class="text-center text-gray-400 mb-8 text-sm">Silahkan masuk ke akun Anda</p>

        <?php if(isset($error)) : ?>
            <div class="bg-red-100 text-red-600 p-3 rounded-lg text-sm mb-4 text-center">Email atau Password salah!</div>
        <?php endif; ?>


        <form action="" method="POST" class="space-y-5">
            <input type="email" name="email" placeholder="Email" class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500" required>
            <input type="password" name="password" placeholder="Password" class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500" required>
            <button type="submit" name="login" class="w-full bg-pink-500 text-white p-4 rounded-2xl font-bold hover:bg-pink-600 transition shadow-lg shadow-pink-200">MASUK</button>
        </form>

        <p class="text-center mt-8 text-sm text-gray-500">
            Belum punya akun? <a href="register.php" class="text-pink-600 font-bold hover:underline">Daftar Akun Baru</a>
        </p>
    </div>
</body>
</html>