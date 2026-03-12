<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dinsos_db"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ==========================================
// FITUR AUDIT TRAIL (CCTV SISTEM)
// ==========================================
function catatLog($koneksi, $username, $aksi) {
    // Tangkap Alamat IP perangkat petugas (Bisa ketahuan dia pakai WiFi mana)
    $ip = $_SERVER['REMOTE_ADDR']; 
    
    // Simpan ke database rahasia secara diam-diam
    $query = "INSERT INTO log_aktivitas (username, aksi, ip_address) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "sss", $username, $aksi, $ip);
    mysqli_stmt_execute($stmt);
}
?>