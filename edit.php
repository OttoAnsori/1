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
$data = mysqli_fetch_assoc($result);

if(!$data) {
    echo "<script>alert('Data tidak valid!'); window.location.href='tampil';</script>";
    exit();
}
?>

<h2>Edit Laporan</h2>

<form action="update" method="POST" enctype="multipart/form-data" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); box-sizing: border-box;">
    
    <input type="hidden" name="token_id" value="<?php echo $data['token_id']; ?>">
    <input type="hidden" name="foto_lama" value="<?php echo $data['foto_pasien']; ?>">

    <div class="form-group">
        <label>Lokasi Kejadian / Alamat (Wajib):</label><br>
        <textarea name="lokasi_kejadian" rows="3" required><?php echo htmlspecialchars($data['lokasi_kejadian']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Nama Klien / Pasien (Opsional):</label><br>
        <input type="text" name="nama_klien" value="<?php echo htmlspecialchars($data['nama_klien']); ?>">
    </div>

    <div class="form-group">
        <label>Jenis Penanganan:</label><br>
        <select name="jenis_penanganan" id="jenis_penanganan" required onchange="aturForm()">
            <option value="OT" <?php if($data['jenis_penanganan'] == 'OT') echo 'selected'; ?>>PPKS (Orang Terlantar)</option>
            <option value="ODGJ" <?php if($data['jenis_penanganan'] == 'ODGJ') echo 'selected'; ?>>Disabilitas Mental (ODGJ)</option>
        </select>
    </div>

    <div class="form-group" id="form_odgj" style="<?php echo ($data['jenis_penanganan'] == 'ODGJ') ? 'display:block;' : 'display:none;'; ?> background-color: #fff3cd; padding: 15px; border-radius: 4px; border-left: 4px solid #ffc107;">
        <label>Bagaimana Kondisi Klien?</label><br>
        <select name="kondisi_odgj" id="kondisi_odgj" onchange="aturForm()">
            <option value="">-- Pilih Kondisi --</option>
            <option value="Ngamuk" <?php if($data['kondisi_odgj'] == 'Ngamuk') echo 'selected'; ?>>Ngamuk / Agresif</option>
            <option value="Tidak ngamuk" <?php if($data['kondisi_odgj'] == 'Tidak ngamuk') echo 'selected'; ?>>Tidak ngamuk / Kooperatif</option>
        </select>
    </div>

    <div class="form-group" id="info_instansi" style="background-color: #d4edda; padding: 15px; border-radius: 4px; border-left: 4px solid #28a745;">
        <span id="teks_instansi" style="font-size: 16px;">Alur Penanganan: <b><?php echo htmlspecialchars($data['instansi_terlibat']); ?></b></span>
        <input type="hidden" name="instansi_terlibat" id="input_instansi" value="<?php echo htmlspecialchars($data['instansi_terlibat']); ?>">
    </div>

    <hr style="border: 0; border-top: 1px dashed #ccc; margin: 20px 0;">

    <div class="form-group" style="background-color: #f8f9fa; padding: 15px; border-radius: 4px; border-left: 4px solid #17a2b8;">
        <label>Catatan Tambahan (Opsional):</label><br>
        <textarea name="catatan_tambahan" rows="3"><?php echo htmlspecialchars($data['catatan_tambahan'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
        <label>Ganti Foto Lampiran? (Kosongkan jika tidak ingin mengganti foto)</label><br>
        <?php if(!empty($data['foto_pasien'])): ?>
            <p style="font-size: 12px; color: #666;">Foto saat ini: <a href="uploads/<?php echo $data['foto_pasien']; ?>" target="_blank">Lihat Foto Lama</a></p>
        <?php endif; ?>
        <input type="file" name="foto_pasien" accept="image/*" style="border: none; padding: 0;">
    </div>

    <div style="display: flex; gap: 10px; margin-top: 25px; flex-wrap: wrap;">
        <button type="submit" name="update" class="btn" style="flex: 1; min-width: 150px; padding: 12px; font-size: 16px; font-weight: bold; background-color: #28a745;">Simpan Perubahan</button>
        <a href="detail?id=<?php echo $data['token_id']; ?>" class="btn" style="flex: 1; min-width: 150px; padding: 12px; font-size: 16px; font-weight: bold; background-color: #dc3545; text-align: center; text-decoration: none; box-sizing: border-box;">Batal</a>
    </div>
</form>

<script>
// Fungsi JS sama seperti di tambah.php
function aturForm() {
    var jenis = document.getElementById("jenis_penanganan").value;
    var divOdgj = document.getElementById("form_odgj");
    var kondisi = document.getElementById("kondisi_odgj").value;
    var info = document.getElementById("info_instansi");
    var teksInfo = document.getElementById("teks_instansi");
    var inputInstansi = document.getElementById("input_instansi");

    if(jenis === "OT") {
        divOdgj.style.display = "none";
        document.getElementById("kondisi_odgj").value = ""; 
        info.style.display = "block"; 
        teksInfo.innerHTML = "Alur Penanganan: <b>Dinsos</b>";
        inputInstansi.value = "Dinsos"; 
    } else if(jenis === "ODGJ") {
        divOdgj.style.display = "block"; 
        if(kondisi === "Ngamuk") {
            info.style.display = "block";
            teksInfo.innerHTML = "Alur Penanganan: <b>Satpol PP ➔ Dinsos ➔ Capil</b>";
            inputInstansi.value = "Satpol PP, Dinsos, Capil";
        } else if(kondisi === "Tidak ngamuk") {
            info.style.display = "block";
            teksInfo.innerHTML = "Alur Penanganan: <b>Dinsos ➔ Capil</b>";
            inputInstansi.value = "Dinsos, Capil";
        }
    }
}
</script>

<?php include 'footer.php'; ?>