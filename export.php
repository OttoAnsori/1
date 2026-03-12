<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    exit('Akses ditolak');
}
include 'koneksi.php';

// Atur Header agar Browser mendownload file sebagai Excel
$nama_file = "Rekap_Laporan_Dinsos_" . date('Ymd_His') . ".xls";
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$nama_file");

// AMBIL FILTER DARI URL
$cari = isset($_GET['cari']) ? $_GET['cari'] : "";
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : "";
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : "";
$gunakan_tanggal = ($tgl_awal != "" && $tgl_akhir != "") ? true : false;

?>

<table border="1">
    <thead>
        <tr>
            <th colspan="9" style="font-size: 16px; font-weight: bold; background-color: #f8f9fa;">
                REKAPITULASI LAPORAN PENANGANAN KLIEN (DINSOS)
            </th>
        </tr>
        <tr>
            <th colspan="9" style="text-align: left;">
                Waktu Tarik Data: <?php echo date('d-m-Y H:i:s'); ?><br>
                Filter Kategori: <?php echo ($kategori != "") ? $kategori : "Semua"; ?><br>
                Rentang Waktu: <?php echo $gunakan_tanggal ? date('d-M-Y', strtotime($tgl_awal)) . " s/d " . date('d-M-Y', strtotime($tgl_akhir)) : "Semua Waktu"; ?>
            </th>
        </tr>
        <tr style="background-color: #343a40; color: white;">
            <th>No</th>
            <th>Waktu Lapor</th>
            <th>Nama Pelapor</th>
            <th>Nama Klien</th>
            <th>Kategori</th>
            <th>Kondisi ODGJ</th>
            <th>Instansi Terlibat</th>
            <th>Lokasi Kejadian</th>
            <th>Catatan Tambahan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // SQL ANTI INJECTION UNTUK EXPORT
        $query_base = "SELECT * FROM pasien WHERE is_deleted = 0";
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

        $query_base .= " ORDER BY id_pasien DESC"; // TANPA LIMIT! SEDOT SEMUA!
        
        $stmt = mysqli_prepare($koneksi, $query_base);
        if($types) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . date('d-m-Y H:i:s', strtotime($row['waktu_lapor'])) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_pelapor']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_klien']) . "</td>";
                echo "<td>" . htmlspecialchars($row['jenis_penanganan']) . "</td>";
                echo "<td>" . htmlspecialchars($row['kondisi_odgj']) . "</td>";
                echo "<td>" . htmlspecialchars($row['instansi_terlibat']) . "</td>";
                echo "<td>" . htmlspecialchars($row['lokasi_kejadian']) . "</td>";
                echo "<td>" . htmlspecialchars($row['catatan_tambahan']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9' style='text-align:center;'>Tidak ada data laporan.</td></tr>";
        }
        ?>
    </tbody>
</table>