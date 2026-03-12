<?php include 'header.php'; ?>

<h2>Data Laporan Penanganan Lapangan</h2>

<?php
// AMBIL SEMUA FILTER DARI URL
$cari = isset($_GET['cari']) ? $_GET['cari'] : "";
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";

// Set default rentang tanggal: dari tanggal 1 bulan ini sampai hari ini
$tgl_awal_default = date('Y-m-01');
$tgl_akhir_default = date('Y-m-d');

$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : $tgl_awal_default;
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : $tgl_akhir_default;

// Apakah filter tanggal diceklis?
$gunakan_tanggal = isset($_GET['tgl_awal']) ? true : false;

// Pagination
$batas_data = 10; 
$halaman_aktif = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if($halaman_aktif < 1) $halaman_aktif = 1;
$offset = ($halaman_aktif - 1) * $batas_data;

// Bikin URL Query String biar gampang pas pindah halaman / download
$queryParams = ['cari' => $cari, 'kategori' => $kategori];
if($gunakan_tanggal) {
    $queryParams['tgl_awal'] = $tgl_awal;
    $queryParams['tgl_akhir'] = $tgl_akhir;
}
$query_string = http_build_query($queryParams);
?>

<div style="margin-bottom: 20px; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    <form action="tampil" method="GET" style="display: flex; flex-direction: column; gap: 15px;">
        
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <label style="margin: 0; font-weight: bold;">Pencarian:</label>
            <input type="text" name="cari" placeholder="Ketik Lokasi / Nama..." value="<?php echo htmlspecialchars($cari); ?>" style="flex: 1; min-width: 150px; margin: 0;">
            
            <label style="margin: 0; font-weight: bold; margin-left: 10px;">Kategori:</label>
            <select name="kategori" style="width: 150px; margin: 0;">
                <option value="">Semua</option>
                <option value="ODGJ" <?php if($kategori == 'ODGJ') echo 'selected'; ?>>ODGJ</option>
                <option value="OT" <?php if($kategori == 'OT') echo 'selected'; ?>>Orang Terlantar</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; background: #e9ecef; padding: 8px 10px; border-radius: 4px; border: 1px solid #ccc; margin:0;">
                <input type="checkbox" id="cek_tanggal" onchange="toggleTanggal()" <?php echo $gunakan_tanggal ? 'checked' : ''; ?> style="width: auto; margin: 0;">
                <span style="font-size: 14px; font-weight: bold;">Tanggal:</span>
            </label>
            
            <input type="date" name="tgl_awal" id="input_tgl_awal" value="<?php echo htmlspecialchars($tgl_awal); ?>" style="max-width: 140px; margin: 0;" <?php echo $gunakan_tanggal ? '' : 'disabled'; ?>>
            <span style="font-weight: bold;">s/d</span>
            <input type="date" name="tgl_akhir" id="input_tgl_akhir" value="<?php echo htmlspecialchars($tgl_akhir); ?>" style="max-width: 140px; margin: 0;" <?php echo $gunakan_tanggal ? '' : 'disabled'; ?>>

            <div style="margin-left: auto; display: flex; gap: 5px;">
                <button type="submit" class="btn" style="background-color: #007bff; margin: 0;">🔍 Filter Data</button>
                <a href="tampil" class="btn" style="background-color: #6c757d; margin: 0;">Reset</a>
            </div>
        </div>

    </form>

    <div style="border-top: 1px solid #eee; padding-top: 15px; margin-top: 15px; text-align: right;">
        <a href="export?<?php echo $query_string; ?>" target="_blank" class="btn" style="background-color: #28a745; margin: 0; font-weight: bold;">
            Download Excel
        </a>
    </div>
</div>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu Lapor</th>
                <th>Nama Pelapor</th>
                <th>Lokasi Kejadian</th>
                <th>Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'koneksi.php';

            // LOGIKA PENCARIAN DINAMIS (Anti SQLi Tingkat Dewa)
            $query_base = "FROM pasien WHERE is_deleted = 0";
            $params = [];
            $types = "";

            if($gunakan_tanggal) {
                $query_base .= " AND DATE(waktu_lapor) BETWEEN ? AND ?";
                $params[] = $tgl_awal;
                $params[] = $tgl_akhir;
                $types .= "ss";
            }
            if(!empty($kategori)) {
                $query_base .= " AND jenis_penanganan = ?";
                $params[] = $kategori;
                $types .= "s";
            }
            if(!empty($cari)) {
                $query_base .= " AND (lokasi_kejadian LIKE ? OR nama_klien LIKE ?)";
                $cari_param = "%$cari%";
                $params[] = $cari_param;
                $params[] = $cari_param;
                $types .= "ss";
            }

            // 1. Hitung Total Data (Untuk Pagination)
            $q_count = "SELECT COUNT(*) as total " . $query_base;
            $stmt_c = mysqli_prepare($koneksi, $q_count);
            if($types) {
                mysqli_stmt_bind_param($stmt_c, $types, ...$params);
            }
            mysqli_stmt_execute($stmt_c);
            $total_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_c))['total'];
            $total_halaman = ceil($total_data / $batas_data);

            // 2. Ambil Data Halaman Ini Saja
            $q_data = "SELECT * " . $query_base . " ORDER BY id_pasien DESC LIMIT ?, ?";
            $params[] = $offset;
            $params[] = $batas_data;
            $types .= "ii";
            
            $stmt_d = mysqli_prepare($koneksi, $q_data);
            if($types) {
                mysqli_stmt_bind_param($stmt_d, $types, ...$params);
            }
            mysqli_stmt_execute($stmt_d);
            $result = mysqli_stmt_get_result($stmt_d);

            if (mysqli_num_rows($result) > 0) {
                $no = $offset + 1; 
                while ($row = mysqli_fetch_assoc($result)) {
                    // Warna badge untuk kategori
                    $warna_kategori = ($row['jenis_penanganan'] == 'ODGJ') ? 'background:#dc3545; color:white;' : 'background:#28a745; color:white;';
                    
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . date('d-M-Y H:i', strtotime($row['waktu_lapor'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_pelapor']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['lokasi_kejadian']) . "</td>";
                    echo "<td><span style='padding: 3px 8px; border-radius: 4px; font-size:12px; font-weight:bold; $warna_kategori'>" . htmlspecialchars($row['jenis_penanganan']) . "</span></td>";
                    echo "<td style='white-space: nowrap;'>
                            <a href='detail?id=" . $row['token_id'] . "' class='btn' style='background-color: #17a2b8; padding: 5px 10px; font-size: 13px;'>Detail / Edit</a> 
                            <a href='hapus?id=" . $row['token_id'] . "' class='btn-hapus' onclick='return confirm(\"Pindahkan ke Keranjang Sampah?\")'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center; padding:20px;'>Tidak ada data yang cocok dengan filter.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php if($total_halaman > 1): ?>
<div style="margin-top: 20px; text-align: center; display: flex; justify-content: center; gap: 5px; flex-wrap: wrap;">
    <?php
    $link_dasar = "tampil?" . $query_string;

    if($halaman_aktif > 1) {
        echo "<a href='$link_dasar&halaman=".($halaman_aktif - 1)."' class='btn' style='background-color: #6c757d; padding: 6px 12px; font-size: 14px;'>&laquo; Prev</a>";
    }

    for($i = 1; $i <= $total_halaman; $i++) {
        if($i == $halaman_aktif) {
            echo "<span class='btn' style='background-color: #007bff; padding: 6px 12px; font-size: 14px; cursor: default;'>$i</span>";
        } else {
            echo "<a href='$link_dasar&halaman=$i' class='btn' style='background-color: #e9ecef; color: #333; padding: 6px 12px; font-size: 14px;'>$i</a>";
        }
    }

    if($halaman_aktif < $total_halaman) {
        echo "<a href='$link_dasar&halaman=".($halaman_aktif + 1)."' class='btn' style='background-color: #6c757d; padding: 6px 12px; font-size: 14px;'>Next &raquo;</a>";
    }
    ?>
</div>
<?php endif; ?>

<script>
function toggleTanggal() {
    var cek = document.getElementById('cek_tanggal');
    var input1 = document.getElementById('input_tgl_awal');
    var input2 = document.getElementById('input_tgl_akhir');
    input1.disabled = !cek.checked;
    input2.disabled = !cek.checked;
}
</script>

<?php include 'footer.php'; ?>