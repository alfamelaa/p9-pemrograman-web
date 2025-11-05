<?php
// Mengambil data dari form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $saldo_awal = $_POST['saldo_awal']; // Saldo awal
    $bunga = $_POST['bunga']; // Bunga per bulan
    $bulan = $_POST['bulan']; // Lama bulan

    // Perhitungan saldo akhir setelah 11 bulan
    $saldo_akhir = $saldo_awal * pow(1 + ($bunga / 100), $bulan);

    // Menampilkan hasil
    echo "<h3>Saldo Akhir Setelah $bulan Bulan: Rp " . number_format($saldo_akhir, 2, ',', '.') . "</h3>";
} else {
    echo "Data tidak valid.";
}
?>