<?php
// GEMBOK HALAMAN
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login");
    exit();
}

include 'koneksi.php';

if(isset($_POST['simpan_admin'])) {
    
    // 1. Bersihkan input
    $username_baru = htmlspecialchars($_POST['username_baru']);
    // Password kita sandikan dengan MD5 agar tidak bisa dibaca jika database bocor
    $password_baru = MD5($_POST['password_baru']); 

    // 2. Cek apakah username sudah pernah dipakai orang lain
    $cek_query = "SELECT * FROM admin WHERE username = ?";
    $stmt_cek = mysqli_prepare($koneksi, $cek_query);
    mysqli_stmt_bind_param($stmt_cek, "s", $username_baru);
    mysqli_stmt_execute($stmt_cek);
    $result_cek = mysqli_stmt_get_result($stmt_cek);

    if(mysqli_num_rows($result_cek) > 0) {
        // Jika username sudah ada
        die("Gagal: Username '$username_baru' sudah digunakan! Silakan pilih nama lain. <br><br><a href='tambah_admin.php'>Kembali</a>");
    }

    // 3. Jika username belum dipakai, simpan ke database
    $query = "INSERT INTO admin (username, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username_baru, $password_baru);
    
    if(mysqli_stmt_execute($stmt)) {
        echo "<h3>Berhasil! Akun petugas baru bernama '$username_baru' telah dibuat.</h3>";
        echo "<a href='tampil'>Kembali ke Halaman Utama</a> | <a href='tambah_admin'>Buat Akun Lain</a>";
    } else {
        echo "Gagal membuat akun: " . mysqli_error($koneksi);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_stmt_close($stmt_cek);
}
?>