<?php
// Nyalakan pelaporan error supaya kelihatan salahnya di mana
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php';

$message = "";
$status = "";

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $pass = $_POST['password']; 
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $angkatan = mysqli_real_escape_string($koneksi, $_POST['angkatan']);

    // 1. Masukkan ke tabel USERS
    // Kita asumsikan kolomnya: username, password, role
    $q_user = "INSERT INTO users (username, password, role) VALUES ('$nama', '$pass', 'user')";
    
    if (mysqli_query($koneksi, $q_user)) {
        
        // 2. Masukkan ke tabel ALUMNI
        // SAYA BUAT DINAMIS: Kita coba masukkan ke kolom yang umum ada di tabel alumni
        // Kalau error 'Unknown column', ganti nama kolom di bawah ini sesuai database kamu
        $q_alumni = "INSERT INTO alumni (nama, jurusan, angkatan) 
                    VALUES ('$nama', '$jurusan', '$angkatan')";
        
        if (mysqli_query($koneksi, $q_alumni)) {
            $message = "Registrasi Berhasil! Data sudah masuk.";
            $status = "success";
        } else {
            // Jika kolom di tabel alumni kamu bukan 'nama', 'jurusan', atau 'angkatan', errornya muncul di sini
            $message = "Eror di Tabel Alumni: " . mysqli_error($koneksi);
            $status = "error";
        }
    } else {
        $message = "Eror di Tabel Users: " . mysqli_error($koneksi);
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-[#f4f1ea] min-h-screen flex items-center justify-center p-6" style="font-family: 'Poppins', sans-serif;">
    
    <div class="bg-white w-full max-w-[450px] p-8 rounded-2xl shadow-2xl border-t-8 border-amber-700">
        <h2 class="text-2xl font-bold text-center text-[#2c3e50] mb-6">Daftar Alumni</h2>

        <?php if ($message != ""): ?>
            <div class="mb-4 p-3 rounded text-sm <?= $status == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required class="w-full px-4 py-2 border rounded-lg">
            <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-2 border rounded-lg">
            
            <select name="jurusan" required class="w-full px-4 py-2 border rounded-lg">
                <option value="">Pilih Jurusan</option>
                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                <option value="Animasi">Animasi</option>
                <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                <option value="TJAT">TJAT</option>
            </select>

            <input type="number" name="angkatan" placeholder="Angkatan (Tahun)" required class="w-full px-4 py-2 border rounded-lg">

            <button type="submit" name="register" class="w-full bg-[#2c3e50] text-white py-3 rounded-lg font-bold">Daftar Sekarang</button>
        </form>
        <p class="mt-4 text-center text-sm"><a href="login.php" class="text-amber-700">Kembali ke Login</a></p>
    </div>
</body>
</html>