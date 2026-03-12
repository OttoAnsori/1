<?php include 'header.php'; ?>

<h2>Formulir Laporan Penanganan Klien</h2>

<form action="simpen" method="POST" enctype="multipart/form-data" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); box-sizing: border-box;">
    
    <div class="form-group">
        <label>Lokasi Kejadian / Alamat (Wajib):</label><br>
        <textarea name="lokasi_kejadian" rows="3" required placeholder="Contoh: Jl. Ahmad Yani, depan pasar..."></textarea>
    </div>

    <div class="form-group">
        <label>Nama Klien / Pasien (Opsional):</label><br>
        <input type="text" name="nama_klien" placeholder="Boleh dikosongkan jika tidak tahu namanya">
    </div>

    <div class="form-group">
        <label>Jenis Penanganan:</label><br>
        <select name="jenis_penanganan" id="jenis_penanganan" required onchange="aturForm()">
            <option value="">-- Pilih Jenis --</option>
            <option value="OT">PPKS (Orang Terlantar)</option>
            <option value="ODGJ">Disabilitas Mental (ODGJ)</option>
        </select>
    </div>

    <div class="form-group" id="form_odgj" style="display: none; background-color: #fff3cd; padding: 15px; border-radius: 4px; border-left: 4px solid #ffc107;">
        <label>Bagaimana Kondisi Klien?</label><br>
        <select name="kondisi_odgj" id="kondisi_odgj" onchange="aturForm()">
            <option value="">-- Pilih Kondisi --</option>
            <option value="Ngamuk">Ngamuk / Agresif</option>
            <option value="Tidak ngamuk">Tidak ngamuk / Kooperatif</option>
        </select>
    </div>

    <div class="form-group" id="info_instansi" style="display: none; background-color: #d4edda; padding: 15px; border-radius: 4px; border-left: 4px solid #28a745;">
        <span id="teks_instansi" style="font-size: 16px;"></span>
        <input type="hidden" name="instansi_terlibat" id="input_instansi">
    </div>

    <div class="form-group" style="background-color: #f8f9fa; padding: 15px; border-radius: 4px; border-left: 4px solid #17a2b8;">
        <label>Catatan Tambahan (Opsional):</label><br>
        <textarea name="catatan_tambahan" rows="3" placeholder="Contoh: Klien butuh pakaian ganti, logistik, atau ada barang bawaan..."></textarea>
    </div>

    <hr style="border: 0; border-top: 1px dashed #ccc; margin: 20px 0;">

    <div class="form-group">
        <label>Upload Foto Klien / Bukti Lapangan (Wajib):</label><br>
        <input type="file" name="foto_pasien" accept="image/*" required style="border: none; padding: 0;">
    </div>

    <div style="display: flex; gap: 10px; margin-top: 25px; flex-wrap: wrap;">
        <button type="submit" name="submit" class="btn" style="flex: 1; min-width: 150px; padding: 12px; font-size: 16px; font-weight: bold; background-color: #007bff;">Kirim Laporan</button>
        <a href="index" class="btn" style="flex: 1; min-width: 150px; padding: 12px; font-size: 16px; font-weight: bold; background-color: #6c757d; text-align: center; text-decoration: none; box-sizing: border-box;">Batal / Kembali</a>
    </div>
</form>

<script>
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
        } else {
            info.style.display = "none";
        }
    } else {
        divOdgj.style.display = "none";
        info.style.display = "none";
    }
}
</script>

<?php include 'footer.php'; ?>