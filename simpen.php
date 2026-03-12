<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login");
    exit();
}

include 'koneksi.php';

if(isset($_POST['submit'])) {
    
    $token_id = bin2hex(random_bytes(5)); 
    
    $nama_pelapor = $_SESSION['username'];
    $lokasi_kejadian = htmlspecialchars($_POST['lokasi_kejadian'] ?? '');
    $nama_klien = htmlspecialchars($_POST['nama_klien'] ?? '');
    $jenis_penanganan = htmlspecialchars($_POST['jenis_penanganan'] ?? '');
    $kondisi_odgj = htmlspecialchars($_POST['kondisi_odgj'] ?? '');
    $instansi_terlibat = htmlspecialchars($_POST['instansi_terlibat'] ?? '');
    
    // TANGKAP CATATAN BARU
    $catatan_tambahan = htmlspecialchars($_POST['catatan_tambahan'] ?? '');

    $nama_foto = ""; 
    if(isset($_FILES['foto_pasien']) && $_FILES['foto_pasien']['error'] == 0) {
        $file_name = $_FILES['foto_pasien']['name'];
        $file_size = $_FILES['foto_pasien']['size'];
        $file_tmp  = $_FILES['foto_pasien']['tmp_name'];
        
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $ekstensi_diizinkan = array('jpg', 'jpeg', 'png');
        
        if(!in_array($ext, $ekstensi_diizinkan)) {
            echo "<script>alert('❌ Gagal: Format foto harus JPG/PNG!'); window.location.href='tambah';</script>";
            exit();
        }
        if($file_size > 2097152) {
            echo "<script>alert('❌ Gagal: Ukuran foto maksimal 2 MB!'); window.location.href='tambah';</script>";
            exit();
        }

        $nama_foto = time() . "_foto." . $ext; 
        move_uploaded_file($file_tmp, "uploads/" . $nama_foto);
    }

    // UPDATE QUERY INSERT
    $query = "INSERT INTO pasien (token_id, nama_pelapor, lokasi_kejadian, nama_klien, jenis_penanganan, kondisi_odgj, instansi_terlibat, catatan_tambahan, foto_pasien) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);
    // Tambah satu 's' lagi untuk catatan
    mysqli_stmt_bind_param($stmt, "sssssssss", $token_id, $nama_pelapor, $lokasi_kejadian, $nama_klien, $jenis_penanganan, $kondisi_odgj, $instansi_terlibat, $catatan_tambahan, $nama_foto);
    
    if(mysqli_stmt_execute($stmt)) {
        $nama_klien_tampil = $nama_klien != "" ? $nama_klien : "Tanpa Identitas";
        catatLog($koneksi, $nama_pelapor, "MEMBUAT Laporan Baru. Klien: $nama_klien_tampil di $lokasi_kejadian");

        echo "<script>
                alert('BERHASIL! Laporan Anda telah tersimpan di sistem.');
                window.location.href='index';
              </script>";
        exit();
        
    } else {
        echo "<script>alert('Terjadi kesalahan pada server saat menyimpan data.'); window.location.href='tambah';</script>";
    }
}
?>