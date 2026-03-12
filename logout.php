<?php
// Mulai session
session_start();

// Hancurkan semua session (Hapus Tiket VIP)
session_destroy();

// Arahkan kembali ke halaman login
header("Location: login");
exit();
?>