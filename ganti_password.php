<?php 
include 'header.php'; 
include 'koneksi.php';

// Tendang petugas yang coba-coba iseng ngetik URL ini
if($_SESSION['username'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Hanya Admin yang berhak mengelola password.'); window.location.href='index';</script>";
    exit();
}

$pesan = "";

if(isset($_POST['reset_pass'])) {
    $username_target = $_POST['username_target'];
    $pass_baru = $_POST['pass_baru'];
    $pass_konfirm = $_POST['pass_konfirm'];

    // Pastikan ketikan sandi baru dan konfirmasinya sama
    if($pass_baru == $pass_konfirm) {
        
        // Ubah sandi baru jadi format Bcrypt
        $pass_hash = password_hash($pass_baru, PASSWORD_BCRYPT);
        
        // Paksa update ke database!
        mysqli_query($koneksi, "UPDATE admin SET password='$pass_hash' WHERE username='$username_target'");
        
        // Catat di CCTV siapa yang di-reset sandinya
        catatLog($koneksi, $_SESSION['username'], "MERESET Password untuk akun: $username_target");
        
        $pesan = "<div style='color: #155724; background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 4px; margin-bottom: 20px;'>✅ <b>Berhasil!</b> Password untuk akun <b>$username_target</b> telah di-reset.</div>";
    } else {
        $pesan = "<div style='color: #721c24; background: #f8d7da; border: 1px solid #f5c2c7; padding: 15px; border-radius: 4px; margin-bottom: 20px;'>❌ <b>Gagal!</b> Password baru dan konfirmasi password tidak sama.</div>";
    }
}
?>

<h2>🔑 Kelola / Reset Password Petugas</h2>
<p style="color: #6c757d; margin-bottom: 20px;">
    Hanya Admin yang dapat mereset dan mengganti password untuk semua akun yang terdaftar di sistem.
</p>

<?php echo $pesan; ?>

<form action="" method="POST" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 500px; box-sizing: border-box;">
    
    <div class="form-group">
        <label>Pilih Akun Petugas</label>
        <select name="username_target" required>
            <option value="">-- Pilih Akun yang Ingin Di-reset --</option>
            <?php
            // Ambil semua daftar nama petugas dari database
            $q_user = mysqli_query($koneksi, "SELECT username FROM admin ORDER BY username ASC");
            while($d_user = mysqli_fetch_assoc($q_user)){
                // Tambahkan label "(Akun Anda)" jika itu akun admin sendiri
                $label = ($d_user['username'] == 'admin') ? " (Akun Anda)" : "";
                echo "<option value='".$d_user['username']."'>".$d_user['username'].$label."</option>";
            }
            ?>
        </select>
    </div>
    
    <hr style="border: 0; border-top: 1px dashed #ccc; margin: 20px 0;">
    
    <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="pass_baru" required placeholder="Masukkan password baru">
    </div>

    <div class="form-group">
        <label>Ulangi Password Baru</label>
        <input type="password" name="pass_konfirm" required placeholder="Ketik ulang password baru">
    </div>
    
    <button type="submit" name="reset_pass" class="btn" style="background-color: #17a2b8; width: 100%; padding: 12px; font-size: 16px; font-weight: bold; margin-top: 10px;">Reset Password Sekarang</button>
</form>

<?php include 'footer.php'; ?>