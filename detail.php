<?php 
include 'header.php'; 
include 'koneksi.php';

if(!isset($_GET['id'])) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='tampil';</script>";
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM pasien WHERE token_id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 0) {
    echo "<script>alert('Data tidak ditemukan atau sudah dihapus!'); window.location.href='tampil';</script>";
    exit();
}
$data = mysqli_fetch_assoc($result);
?>

<h2>Detail Laporan Lapangan</h2>

<div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px;">
    
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <div style="flex: 1; min-width: 250px; text-align: center;">
            <p style="font-weight: bold; margin-top: 0;">Foto Lampiran:</p>
            <?php if(!empty($data['foto_pasien']) && file_exists("uploads/".$data['foto_pasien'])): ?>
                <img src="uploads/<?php echo $data['foto_pasien']; ?>" alt="Foto Klien" style="max-width: 100%; border-radius: 8px; border: 1px solid #ddd; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <?php else: ?>
                <div style="background: #e9ecef; padding: 50px 20px; border-radius: 8px; color: #6c757d;">Tidak ada foto</div>
            <?php endif; ?>
        </div>

        <div style="flex: 2; min-width: 300px;">
            <table style="width: 100%; border: none;">
                <tr>
                    <td style="padding: 8px 0; width: 150px; border: none; font-weight: bold; color: #555;">Waktu Lapor</td>
                    <td style="padding: 8px 0; border: none;">: <?php echo date('d M Y - H:i:s', strtotime($data['waktu_lapor'])); ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border: none; font-weight: bold; color: #555;">Nama Pelapor</td>
                    <td style="padding: 8px 0; border: none;">: <span style="background: #e2e3e5; padding: 3px 8px; border-radius: 4px;"><?php echo htmlspecialchars($data['nama_pelapor']); ?></span></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border: none; font-weight: bold; color: #555;">Nama</td>
                    <td style="padding: 8px 0; border: none;">: <?php echo htmlspecialchars($data['nama_klien'] != "" ? $data['nama_klien'] : "Tanpa Identitas (Mr/Mrs. X)"); ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border: none; font-weight: bold; color: #555;">Kategori</td>
                    <td style="padding: 8px 0; border: none;">: <?php echo htmlspecialchars($data['jenis_penanganan']); ?></td>
                </tr>
                <?php if($data['jenis_penanganan'] == 'ODGJ'): ?>
                <tr>
                    <td style="padding: 8px 0; border: none; font-weight: bold; color: #555;">Kondisi</td>
                    <td style="padding: 8px 0; border: none;">: <span style="color: <?php echo ($data['kondisi_odgj']=='Ngamuk') ? '#dc3545' : '#28a745'; ?>; font-weight: bold;"><?php echo htmlspecialchars($data['kondisi_odgj']); ?></span></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td style="padding: 8px 0; border: none; font-weight: bold; color: #555;">Instansi Terlibat</td>
                    <td style="padding: 8px 0; border: none;">: <?php echo htmlspecialchars($data['instansi_terlibat']); ?></td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border: none; font-weight: bold; color: #555; vertical-align: top;">Lokasi Kejadian</td>
                    <td style="padding: 8px 0; border: none; vertical-align: top;">: <?php echo nl2br(htmlspecialchars($data['lokasi_kejadian'])); ?></td>
                </tr>
                
                <tr>
                    <td colspan="2" style="padding: 15px 0 0 0; border: none;">
                        <div style="background-color: #fff8e1; border: 1px solid #ffe082; padding: 15px; border-radius: 8px;">
                            <p style="margin: 0 0 5px 0; font-weight: bold; color: #f57f17;">Catatan Tambahan:</p>
                            <span style="color: #333; line-height: 1.5;">
                                <?php 
                                    if(!empty($data['catatan_tambahan'])) {
                                        echo nl2br(htmlspecialchars($data['catatan_tambahan']));
                                    } else {
                                        echo "<i style='color:#9e9e9e;'>Tidak ada catatan tambahan.</i>";
                                    }
                                ?>
                            </span>
                        </div>
                    </td>
                </tr>

            </table>
        </div>
    </div>
    
    <hr style="border: 0; border-top: 1px dashed #ccc; margin: 25px 0;">
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="tampil" class="btn" style="background-color: #6c757d; padding: 10px 20px;">⬅ Kembali</a>
        <a href="edit?id=<?php echo $data['token_id']; ?>" class="btn" style="background-color: #ffc107; color: #212529; font-weight: bold; padding: 10px 20px;">✏️ Edit Data Laporan</a>
    </div>
</div>

<?php include 'footer.php'; ?>