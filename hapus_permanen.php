<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login");
    exit();
}

include 'koneksi.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Cek & Hapus Fotonya dulu dari folder uploads
    $q_foto = mysqli_query($koneksi, "SELECT foto_pasien FROM pasien WHERE token_id = '$id'");
    $d_foto = mysqli_fetch_assoc($q_foto);
    if($d_foto && !empty($d_foto['foto_pasien'])) {
        $path_foto = "uploads/" . $d_foto['foto_pasien'];
        if(file_exists($path_foto)) {
            unlink($path_foto);
        }
    }
    
    // 2. Hancurkan data dari Database seutuhnya
    $query = "DELETE FROM pasien WHERE token_id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $id);
    
    if(mysqli_stmt_execute($stmt)) {
        // CCTV Mencatat
        $nama_pelaku = $_SESSION['username'];
        $aktivitas = "MENGHANCURKAN PERMANEN Laporan beserta Fotonya. Token: $id";
        catatLog($koneksi, $nama_pelaku, $aktivitas);
    }
}

header("Location: sampah");
exit();
?>