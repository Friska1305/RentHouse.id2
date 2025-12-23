<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php?pesan=wajib_login");
    exit;
}
?>
<?php
include '../config.php';

// Ambil data kategori untuk Dropdown
$categories = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_rumah'];
    $cat_id = $_POST['category_id'];
    $harga = $_POST['harga'];
    $alamat = $_POST['alamat'];
    
    // Logic Upload Foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmp, "../assets/img/".$foto);

    $query = "INSERT INTO houses (category_id, nama_rumah, harga_per_bulan, alamat, foto) 
              VALUES ('$cat_id', '$nama', '$harga', '$alamat', '$foto')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: manage_houses.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-pink-50 font-[Poppins] p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold text-pink-600 mb-6">Tambah Properti Baru</h2>
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Rumah</label>
                <input type="text" name="nama_rumah" class="w-full p-2 border border-pink-200 rounded mt-1" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori (Relasi)</label>
                <select name="category_id" class="w-full p-2 border border-pink-200 rounded mt-1">
                    <?php while($c = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $c['id_category'] ?>"><?= $c['nama_kategori'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Harga per Bulan</label>
                <input type="number" name="harga" class="w-full p-2 border border-pink-200 rounded mt-1" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                <textarea name="alamat" class="w-full p-2 border border-pink-200 rounded mt-1"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Foto Properti</label>
                <input type="file" name="foto" class="w-full mt-1" required>
            </div>
            <div class="flex gap-2 pt-4">
                <button type="submit" name="submit" class="bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600">Simpan</button>
                <a href="manage_houses.php" class="bg-gray-200 px-6 py-2 rounded-lg">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>