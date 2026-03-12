<?php
session_start();
include 'koneksi.php';

if(isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    header("Location: index");
    exit();
}

$error = "";

if(isset($_POST['btn_login'])) {
    $nama_pelapor = mysqli_real_escape_string($koneksi, $_POST['nama_pelapor']);
    $password_input = $_POST['password'];

    // 1. Cari Karyawan di database
    $query = "SELECT * FROM admin WHERE username=?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $nama_pelapor);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // ==========================================
        // FITUR ISO 27001: ANTI BRUTE-FORCE
        // ==========================================
        $waktu_sekarang = time();
        $batas_kunci = 300; // 300 detik = 5 Menit
        $is_locked = false;

        // Cek apakah akun sedang dalam masa hukuman (terkunci)
        if($row['login_attempts'] >= 3) {
            $selisih = $waktu_sekarang - $row['last_failed_login'];
            
            if($selisih < $batas_kunci) {
                // Hukuman masih berlaku!
                $sisa_waktu = ceil(($batas_kunci - $selisih) / 60);
                $error = "🚨 Terlalu banyak percobaan! Akun terkunci. Coba lagi dalam $sisa_waktu menit.";
                $is_locked = true;
            } else {
                // Hukuman sudah selesai (sudah lewat 5 menit), pemaafan diberikan.
                mysqli_query($koneksi, "UPDATE admin SET login_attempts = 0 WHERE username = '$nama_pelapor'");
                $row['login_attempts'] = 0; 
            }
        }

        // ==========================================
        // PROSES PENCOCOKAN SANDI (Jika tidak terkunci)
        // ==========================================
        if(!$is_locked) {
            if(password_verify($password_input, $row['password'])) {
                // SUKSES LOGIN: Reset catatan salah ke 0
                mysqli_query($koneksi, "UPDATE admin SET login_attempts = 0 WHERE username = '$nama_pelapor'");

                $_SESSION['username'] = $nama_pelapor;
                $_SESSION['status'] = "login";
                
                header("Location: index");
                exit();
            } else {
                // GAGAL LOGIN: Tambah hukuman +1
                $attempts_baru = $row['login_attempts'] + 1;
                mysqli_query($koneksi, "UPDATE admin SET login_attempts = $attempts_baru, last_failed_login = $waktu_sekarang WHERE username = '$nama_pelapor'");

                // Hitung sisa nyawa
                $sisa_coba = 3 - $attempts_baru;
                if($sisa_coba > 0) {
                    $error =  "PIN / Password salah! Kesempatan tersisa: <b>$sisa_coba kali</b>.";
                } else {
                    $error = "Akun Anda telah dikunci selama 5 menit karena salah 3 kali berturut-turut!";
                }
            }
        }
    } else {
        $error = "Nama Pelapor tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelapor - Dinsos</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #e9ecef; margin: 0; padding: 20px; box-sizing: border-box;}
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 350px; }
        .login-box h2 { text-align: center; color: #343a40; margin-top: 0; margin-bottom: 5px; }
        .login-box p { text-align: center; color: #6c757d; font-size: 14px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; font-size: 14px; color: #333; }
        input { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;}
        button { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; cursor: pointer; border-radius: 4px; font-size: 16px; font-weight: bold; margin-top: 10px; }
        button:hover { background-color: #0056b3; }
        .error { color: #842029; text-align: center; margin-bottom: 15px; font-size: 14px; background: #f8d7da; padding: 10px; border-radius: 4px; border: 1px solid #f5c2c7;}
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Sistem Laporan</h2>
        <p>Dinas Sosial Kabupaten Cilacap</p>
        
        <?php if($error != "") { echo "<div class='error'>$error</div>"; } ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Nama Pelapor (Karyawan Terdaftar)</label>
                <input type="text" name="nama_pelapor" required placeholder="Contoh: Budi Santoso">
            </div>
            <div class="form-group">
                <label>PIN / Password</label>
                <input type="password" name="password" required placeholder="Masukkan PIN/Password">
            </div>
            <button type="submit" name="btn_login">Mulai Pendataan</button>
        </form>
    </div>

</body>
</html>