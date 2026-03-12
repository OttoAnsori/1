<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login");
    exit();
}

include 'koneksi.php';

if(isset($_GET['id'])) {
    $id = $_GET['id']; 

    // UPDATE: is_deleted jadi 1, DAN catat waktu_hapus = waktu sekarang!
    $query = "UPDATE pasien SET is_deleted = 1, waktu_hapus = CURRENT_TIMESTAMP WHERE token_id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $id);
    
    if(mysqli_stmt_execute($stmt)) {
        $nama_pelaku = $_SESSION['username'];
        $aktivitas = "MENGHAPUS (Soft-Delete) Laporan dengan Token: $id";
        catatLog($koneksi, $nama_pelaku, $aktivitas);
    }
}

header("Location: tampil");
exit();
?>