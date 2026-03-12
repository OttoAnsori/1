<?php 
include 'header.php'; 
include 'koneksi.php';

if($_SESSION['username'] != 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location.href='index';</script>";
    exit();
}

// ==========================================
// FITUR PEMBERSIH OTOMATIS (AUTO-SWEEP 30 HARI)
// ==========================================
// Cari data sampah yang umurnya sudah lebih dari 30 hari
$q_sweep = mysqli_query($koneksi, "SELECT token_id, foto_pasien FROM pasien WHERE is_deleted = 1 AND waktu_hapus < NOW() - INTERVAL 30 DAY");

while($d_sweep = mysqli_fetch_assoc($q_sweep)) {
    $token_usang = $d_sweep['token_id'];
    
    // 1. Hapus Fotonya secara fisik
    if(!empty($d_sweep['foto_pasien'])) {
        $path_foto = "uploads/" . $d_sweep['foto_pasien'];
        if(file_exists($path_foto)) { unlink($path_foto); }
    }
    
    // 2. Hapus dari Database secara permanen
    mysqli_query($koneksi, "DELETE FROM pasien WHERE token_id = '$token_usang'");
    
    // 3. Catat ke CCTV bahwa Sistem Otomatis yang menghapus
    catatLog($koneksi, "SISTEM OTOMATIS", "MENGHANCURKAN PERMANEN Laporan Kadaluarsa (Lewat 30 Hari). Token: $token_usang");
}
// ==========================================
?>

<h2>Keranjang Sampah (Recycle Bin)</h2>
<div style="background-color: #d1ecf1; border-left: 4px solid #17a2b8; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
    <p style="margin: 0; color: #0c5460; font-size: 14px;">
        <b>Note:</b> Data yang berada di Keranjang Sampah selama lebih dari <b>30 hari</b> akan dihapus permanen secara otomatis untuk menghemat penyimpanan server.
    </p>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr style="background-color: #f8d7da; color: #842029;">
                <th>No</th>
                <th>Tgl Dihapus</th>
                <th>Nama Pelapor</th>
                <th>Lokasi Kejadian</th>
                <th>Jenis</th>
                <th>Aksi Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Tampilkan data sampah yang tersisa
            $query = "SELECT * FROM pasien WHERE is_deleted = 1 ORDER BY waktu_hapus DESC";
            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    
                    // Hitung sisa hari sebelum musnah otomatis
                    $tgl_hapus = new DateTime($row['waktu_hapus']);
                    $tgl_sekarang = new DateTime();
                    $selisih = $tgl_sekarang->diff($tgl_hapus)->days;
                    $sisa_hari = 30 - $selisih;
                    
                    echo "<tr style='background-color: #fff3cd;'>"; 
                    echo "<td>" . $no++ . "</td>";
                    
                    // Tampilkan tanggal dihapus dan info sisa harinya
                    echo "<td>" . date('d-M-Y', strtotime($row['waktu_hapus'])) . "<br><small style='color: #dc3545;'>Musnah dlm $sisa_hari hari</small></td>";
                    
                    echo "<td>" . htmlspecialchars($row['nama_pelapor']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['lokasi_kejadian']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis_penanganan']) . "</td>";
                    echo "<td style='white-space: nowrap;'>
                            <a href='restore?id=" . $row['token_id'] . "' class='btn' style='background-color: #28a745; padding: 5px 10px; font-size: 13px;' onclick='return confirm(\"Pulihkan data ini kembali?\")'>♻️ Restore</a> 
                            
                            <a href='hapus_permanen?id=" . $row['token_id'] . "' class='btn-hapus' style='background-color: #212529;' onclick='return confirm(\"Hapus permanen sekarang juga?\")'>☠️ Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center; padding: 20px;'>Keranjang sampah kosong. Bersih dan aman!</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>