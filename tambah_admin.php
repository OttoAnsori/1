<?php 
include 'header.php'; 
include 'koneksi.php';

// Proteksi Ganda: Pastikan cuma 'admin' utama yang bisa buka halaman ini
if($_SESSION['username'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Hanya admin utama yang boleh menambah petugas.'); window.location.href='index';</script>";
    exit();
}

// Proses pembuatan akun petugas baru pakai Bcrypt
if(isset($_POST['tambah_petugas'])) {
    $username_baru = htmlspecialchars($_POST['username']);
    
    // Ini keajaiban Bcrypt-nya!
    $password_baru = password_hash($_POST['password'], PASSWORD_BCRYPT); 

    // Cek apakah nama petugas sudah pernah dipakai
    $cek = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username_baru'");
    if(mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Gagal: Nama petugas sudah terdaftar, gunakan nama lain!');</script>";
    } else {
        $query = "INSERT INTO admin (username, password) VALUES (?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "ss", $username_baru, $password_baru);
        
        if(mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Sukses: Akun petugas berhasil dibuat!'); window.location.href='index';</script>";
        } else {
            echo "Gagal: " . mysqli_error($koneksi);
        }
    }
}
?>

<h2>⚙️ Buat Akun Petugas Baru</h2>
<a href="index" class="btn" style="background-color: #6c757d; margin-bottom: 20px;">⬅ Kembali ke Beranda</a>

<form action="" method="POST" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); max-width: 500px; box-sizing: border-box;">
    
    <div style="margin-bottom: 20px; padding: 15px; background-color: #e2e3e5; border-left: 4px solid #6c757d; border-radius: 4px;">
        <p style="margin: 0; font-size: 14px; color: #383d41;">
            <b>Info Keamanan:</b> Password akan otomatis dienkripsi dengan standar <i>Bcrypt</i> sebelum disimpan ke database.
        </p>
    </div>

    <div class="form-group">
        <label>Nama Petugas (Untuk Login)</label>
        <input type="text" name="username" required placeholder="Contoh: Budi Lapangan">
    </div>
    
    <div class="form-group">
        <label>PIN / Password</label>
        <input type="password" name="password" required placeholder="Masukkan PIN / Password rahasia">
    </div>
    
    <button type="submit" name="tambah_petugas" class="btn" style="background-color: #007bff; width: 100%; padding: 12px; font-size: 16px; font-weight: bold; margin-top: 10px;">Simpan Akun Petugas</button>
</form>

<?php include 'footer.php'; ?>