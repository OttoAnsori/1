<?php 
include 'header.php'; 
include 'koneksi.php';

// Proteksi Ganda: Kalau ada petugas iseng ngetik url '/log' di browser, tendang balik!
if($_SESSION['username'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Ini adalah area rahasia Admin.'); window.location.href='index';</script>";
    exit();
}
?>

<h2>🕵️ Rekaman Jejak Aktivitas (Audit Trail)</h2>
<p style="color: #6c757d; margin-bottom: 20px;">
    Memantau seluruh pergerakan petugas di dalam sistem. Data ini dilindungi dan tidak dapat dihapus.
</p>

<div class="table-responsive">
    <table>
        <thead>
            <tr style="background-color: #343a40; color: white;">
                <th>No</th>
                <th>Waktu Kejadian</th>
                <th>Nama Pelaku</th>
                <th>Aktivitas yang Dilakukan</th>
                <th>Alamat IP (Perangkat)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Ambil 200 rekaman terakhir, diurutkan dari yang paling baru
            $query = "SELECT * FROM log_aktivitas ORDER BY id_log DESC LIMIT 200";
            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    // Beri warna merah muda kalau aktivitasnya "MENGHAPUS"
                    $warna_baris = (strpos($row['aksi'], 'MENGHAPUS') !== false) ? "background-color: #f8d7da;" : "";

                    echo "<tr style='$warna_baris'>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . date('d-M-Y H:i:s', strtotime($row['waktu'])) . "</td>";
                    echo "<td><b style='color: #007bff;'>" . htmlspecialchars($row['username']) . "</b></td>";
                    echo "<td>" . htmlspecialchars($row['aksi']) . "</td>";
                    echo "<td><code style='background:#e9ecef; padding:3px 6px; border-radius:4px; font-size:13px;'>" . htmlspecialchars($row['ip_address']) . "</code></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center; padding: 20px;'>Belum ada rekaman aktivitas. Coba tambah atau hapus data laporan dulu!</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>