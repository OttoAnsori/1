<?php
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login");
    exit();
}

$batas_waktu = 36000; 
if(isset($_SESSION['waktu_terakhir'])) {
    $selisih_waktu = time() - $_SESSION['waktu_terakhir']; 
    if($selisih_waktu > $batas_waktu) {
        session_unset();
        session_destroy();
        echo "<script>alert('Sesi Anda telah habis, silakan login kembali.'); window.location.href='login';</script>";
        exit();
    }
}
$_SESSION['waktu_terakhir'] = time();
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pelaporan Dinsos</title>
    
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background-color: #f4f6f9; }
        
        .navbar { background-color: #343a40; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); flex-wrap: wrap; gap: 10px; }
        .navbar-brand { font-size: 20px; font-weight: bold; text-decoration: none; color: white; }
        
        .navbar-menu { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .navbar-menu a { color: #c2c7d0; text-decoration: none; font-weight: 500; transition: color 0.3s; }
        .navbar-menu a:hover { color: white; }
        .logout-btn { background-color: #dc3545; padding: 6px 12px; border-radius: 4px; color: white !important; font-size: 14px;}
        .logout-btn:hover { background-color: #c82333; }

        .content { padding: 20px; max-width: 1000px; margin: 0 auto; box-sizing: border-box; }
        
        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; margin-top: 15px; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 4px;}
        table { width: 100%; border-collapse: collapse; min-width: 600px; } 
        table, th, td { border: 1px solid #e9ecef; }
        th, td { padding: 10px; text-align: left; font-size: 14px; }
        th { background-color: #f8f9fa; color: #333; }
        
        .btn { display: inline-block; padding: 8px 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; text-align: center;}
        .btn:hover { background-color: #218838; }
        .btn-hapus { background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 13px;}
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; font-size: 14px;}
        input, select, textarea { width: 100%; max-width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;}
        
        @media (max-width: 600px) {
            .navbar { flex-direction: column; text-align: center; }
            .navbar-menu { justify-content: center; width: 100%; }
            .content { padding: 15px; }
        }
    </style>

    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#343a40">
    <link rel="apple-touch-icon" href="icon-512.png">

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('sw.js')
                    .then(reg => console.log('Service Worker sukses terdaftar!', reg))
                    .catch(err => console.log('Service Worker gagal!', err));
            });
        }
    </script>

</head>
<body>
    
    <div class="navbar">
        <a href="index" class="navbar-brand">Sistem Dinsos</a>
        
        <div class="navbar-menu">
            <span style="font-size: 14px; color: #adb5bd;">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="index">Beranda</a>

            <?php if($_SESSION['username'] == 'admin') { ?>
                <a href="log" style="color: #ffc107; font-weight: bold;">CCTV</a>
                <a href="sampah" style="color: #dc3545; font-weight: bold;">Sampah</a>
                <a href="ganti_password" style="color: #17a2b8; font-weight: bold;">Kelola Password</a>
            <?php } ?>
            
            <a href="logout" class="logout-btn" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Logout</a>
        </div>
    </div>

    <div class="content">