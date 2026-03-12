<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login");
    exit();
}

include 'koneksi.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // UPDATE: Kembalikan is_deleted jadi 0, DAN kosongkan waktu_hapusnya (NULL)
    $query = "UPDATE pasien SET is_deleted = 0, waktu_hapus = NULL WHERE token_id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $id);
    
    if(mysqli_stmt_execute($stmt)) {
        $nama_pelaku = $_SESSION['username'];
        $aktivitas = "MEMULIHKAN (Restore) Laporan dari tong sampah. Token: $id";
        catatLog($koneksi, $nama_pelaku, $aktivitas);
    }
}

header("Location: sampah");
exit();
?>