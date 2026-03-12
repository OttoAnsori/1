<?php include 'header.php'; ?>

<div style="text-align: center; margin-top: 60px; margin-bottom: 60px;">
    <h2>Selamat Datang di Sistem Pelaporan Dinas Sosial</h2>
    <p style="color: #6c757d; font-size: 16px; margin-bottom: 50px;">
        Anda login sebagai Pelapor: <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>
    </p>
    
    <a href="tambah" style="display: inline-block; background-color: #007bff; color: white; padding: 20px 40px; font-size: 22px; text-decoration: none; border-radius: 8px; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.2); transition: 0.3s;">
        ➕ Buat Laporan Baru
    </a>

    <br><br><br><br>

    <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
        <a href="tampil" style="display: inline-block; background-color: #28a745; color: white; padding: 12px 25px; font-size: 16px; text-decoration: none; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            Lihat Data Laporan
        </a>
        
        <a href="statistik" style="display: inline-block; background-color: #17a2b8; color: white; padding: 12px 25px; font-size: 16px; text-decoration: none; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            Lihat Statistik
        </a>

        <?php if($_SESSION['username'] == 'admin') { ?>
            <a href="tambah_admin" style="display: inline-block; background-color: #ffc107; color: black; padding: 12px 25px; font-size: 16px; text-decoration: none; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                Buat Akun Petugas
            </a>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>