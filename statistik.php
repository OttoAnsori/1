<?php 
include 'header.php'; 
include 'koneksi.php';

// Menghitung Statistik dari Database (HANYA YANG is_deleted = 0)
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pasien WHERE is_deleted = 0");
$total_laporan = mysqli_fetch_assoc($q_total)['jml'];

$q_odgj = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pasien WHERE jenis_penanganan = 'ODGJ' AND is_deleted = 0");
$total_odgj = mysqli_fetch_assoc($q_odgj)['jml'];

$q_ot = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pasien WHERE jenis_penanganan = 'OT' AND is_deleted = 0");
$total_ot = mysqli_fetch_assoc($q_ot)['jml'];
?>

<div style="text-align: center; margin-top: 20px; margin-bottom: 40px;">
    <h2>Statistik Penanganan Klien Dinas Sosial</h2>
    <p style="color: #6c757d;">Ringkasan total data laporan aktif yang telah masuk ke dalam sistem.</p>
</div>

<div style="display: flex; justify-content: center; gap: 30px; margin-bottom: 50px; flex-wrap: wrap;">
    
    <div style="background: white; padding: 30px 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 200px; text-align: center; border-bottom: 6px solid #007bff;">
        <h3 style="margin: 0; font-size: 40px; color: #007bff;"><?php echo $total_laporan; ?></h3>
        <p style="margin: 10px 0 0 0; color: #495057; font-size: 16px; font-weight: bold;">Total Laporan</p>
        <p style="margin: 5px 0 0 0; color: #6c757d; font-size: 13px;">Semua Kategori</p>
    </div>
    
    <div style="background: white; padding: 30px 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 200px; text-align: center; border-bottom: 6px solid #dc3545;">
        <h3 style="margin: 0; font-size: 40px; color: #dc3545;"><?php echo $total_odgj; ?></h3>
        <p style="margin: 10px 0 0 0; color: #495057; font-size: 16px; font-weight: bold;">Total ODGJ</p>
        <p style="margin: 5px 0 0 0; color: #6c757d; font-size: 13px;">Orang Dengan Gangguan Jiwa</p>
    </div>
    
    <div style="background: white; padding: 30px 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 200px; text-align: center; border-bottom: 6px solid #28a745;">
        <h3 style="margin: 0; font-size: 40px; color: #28a745;"><?php echo $total_ot; ?></h3>
        <p style="margin: 10px 0 0 0; color: #495057; font-size: 16px; font-weight: bold;">Total OT</p>
        <p style="margin: 5px 0 0 0; color: #6c757d; font-size: 13px;">Orang Terlantar</p>
    </div>

</div>

<div style="text-align: center;">
    <a href="tampil" class="btn" style="background-color: #6c757d; padding: 10px 20px;">⬅ Kembali ke Data Laporan</a>
</div>

<?php include 'footer.php'; ?>