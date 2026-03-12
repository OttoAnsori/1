<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login");
    exit();
}

include 'koneksi.php';

if(isset($_POST['update'])) {
    
    $token_id = $_POST['token_id'];
    $foto_lama = $_POST['foto_lama'];
    
    $lokasi_kejadian = htmlspecialchars($_POST['lokasi_kejadian']);
    $nama_klien = htmlspecialchars($_POST['nama_klien']);
    $jenis_penanganan = htmlspecialchars($_POST['jenis_penanganan']);
    $kondisi_odgj = htmlspecialchars($_POST['kondisi_odgj']);
    $instansi_terlibat = htmlspecialchars($_POST['instansi_terlibat']);

    $nama_foto = $foto_lama; // Secara default, gunakan foto lama

    // Cek apakah user mengupload foto baru
    if(isset($_FILES['foto_pasien']) && $_FILES['foto_pasien']['error'] == 0) {
        $file_name = $_FILES['foto_pasien']['name'];
        $file_size = $_FILES['foto_pasien']['size'];
        $file_tmp  = $_FILES['foto_pasien']['tmp_name'];
        
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $ekstensi_diizinkan = array('jpg', 'jpeg', 'png');
        
        if(!in_array($ext, $ekstensi_diizinkan)) {
            echo "<script>alert('Gagal: Format foto harus JPG/PNG!'); window.location.href='edit?id=$token_id';</script>";
            exit();
        }
        if($file_size > 2097152) {
            echo "<script>alert('Gagal: Ukuran foto maksimal 2 MB!'); window.location.href='edit?id=$token_id';</script>";
            exit();
        }

        // Nama foto baru
        $nama_foto = time() . "_revisi." . $ext; 
        
        // Pindahkan foto baru
        if(move_uploaded_file($file_tmp, "uploads/" . $nama_foto)) {
            // Hapus foto lama dari server supaya hemat memori
            if(!empty($foto_lama) && file_exists("uploads/" . $foto_lama)) {
                unlink("uploads/" . $foto_lama);
            }
        }
    }

    // Eksekusi Update ke Database (Anti SQLi)
    $query = "UPDATE pasien SET lokasi_kejadian=?, nama_klien=?, jenis_penanganan=?, kondisi_odgj=?, instansi_terlibat=?, catatan_tambahan=?, foto_pasien=? WHERE token_id=?";
$stmt = mysqli_prepare($koneksi, $query);
// Parameternya nambah "s" satu
mysqli_stmt_bind_param($stmt, "ssssssss", $lokasi_kejadian, $nama_klien, $jenis_penanganan, $kondisi_odgj, $instansi_terlibat, $catatan_tambahan, $nama_foto, $token_id);
    
    if(mysqli_stmt_execute($stmt)) {
        // ---- CCTV BERAKSI ----
        $nama_pelaku = $_SESSION['username'];
        $aktivitas = "MENGEDIT Laporan. Klien: $nama_klien (Token: $token_id)";
        catatLog($koneksi, $nama_pelaku, $aktivitas);
        // ----------------------

        echo "<script>
                alert('Data Berhasil Diperbarui!');
                window.location.href='detail?id=$token_id';
              </script>";
        exit();
    } else {
        echo "<script>alert('Terjadi kesalahan saat menyimpan data.'); window.location.href='edit?id=$token_id';</script>";
    }
}
?>