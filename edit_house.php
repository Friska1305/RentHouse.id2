<?php 
include '../config.php'; 
cek_admin();


$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM houses WHERE id_house = '$id'");
$h = mysqli_fetch_assoc($query);


if (!$h) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='manage_houses.php';</script>";
    exit;
}


if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_rumah']);
    $cat_id = $_POST['category_id'];
    $harga = $_POST['harga'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $foto_lama = $_POST['foto_lama'];
    
    
    if ($_FILES['foto']['error'] === 4) {
        $foto = $foto_lama;
    } else {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, "../assets/img/".$foto);
    }

    $sql = "UPDATE houses SET category_id='$cat_id', nama_rumah='$nama', harga_per_bulan='$harga', alamat='$alamat', foto='$foto' WHERE id_house='$id'";
    
    if(mysqli_query($conn, $sql)) {
        echo "<script>alert('Data berhasil diubah!'); window.location='manage_houses.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Properti - RentHouse.id</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-pink-50 p-6 md:p-20">

    <div class="max-w-2xl mx-auto bg-white p-8 md:p-12 rounded-[40px] shadow-2xl border-b-8 border-pink-500">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-pink-600">Edit Data Properti</h2>
            <p class="text-gray-400 text-sm italic">Perbarui informasi rumah atau harga sewa</p>
        </div>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="foto_lama" value="<?= $h['foto'] ?>">
            
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Nama Rumah</label>
                <input type="text" name="nama_rumah" value="<?= $h['nama_rumah'] ?>" 
                       class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Kategori</label>
                <select name="category_id" class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white">
                    <?php
                    $categories = mysqli_query($conn, "SELECT * FROM categories");
                    while($cat = mysqli_fetch_assoc($categories)) :
                    ?>
                        <option value="<?= $cat['id_category'] ?>" <?= ($cat['id_category'] == $h['category_id']) ? 'selected' : '' ?>>
                            <?= $cat['nama_kategori'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Harga per Bulan (Rp)</label>
                <input type="number" name="harga" value="<?= $h['harga_per_bulan'] ?>" 
                       class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Alamat Lengkap</label>
                <textarea name="alamat" rows="3" class="w-full p-4 bg-gray-50 border border-pink-100 rounded-2xl outline-pink-500 transition focus:bg-white" required><?= $h['alamat'] ?></textarea>
            </div>

            <div class="bg-pink-50 p-6 rounded-3xl border border-pink-100 flex items-center gap-6">
                <div class="text-center">
                    <p class="text-[10px] font-bold text-pink-400 uppercase mb-2">Foto Saat Ini</p>
                    <img src="../assets/img/<?= $h['foto'] ?>" class="w-24 h-24 object-cover rounded-xl shadow-md border-2 border-white">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Ganti Foto Properti</label>
                    <input type="file" name="foto" class="text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-pink-500 file:text-white hover:file:bg-pink-600">
                </div>
            </div>

            <div class="flex gap-4 pt-6">
                <a href="manage_houses.php" class="flex-1 text-center p-4 text-gray-400 font-bold hover:text-pink-500 transition">Batal</a>
                <button type="submit" name="update" class="flex-1 bg-pink-500 text-white p-4 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-pink-600 transition uppercase tracking-widest">
                    Update Data
                </button>
            </div>
        </form>
    </div>

</body>
</html>