<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Mengambil data dari form
        $saldo_awal = $_POST['saldo_awal'];
        $bunga = $_POST['bunga'];
        $bulan = $_POST['bulan'];

        // Validasi input
        if (!empty($saldo_awal) && !empty($bunga) && !empty($bulan)) {
            // Menghitung saldo akhir
            $saldo_akhir = $saldo_awal * pow(1 + ($bunga / 100), $bulan);
            echo "<h2>Hasil Perhitungan</h2>";
            echo "<p>Saldo Awal: Rp " . number_format($saldo_awal, 0, ',', '.') . "</p>";
            echo "<p>Bunga Perbulan: " . $bunga . "%</p>";
            echo "<p>Lama Bulan: " . $bulan . " bulan</p>";
            echo "<p>Saldo Akhir Setelah " . $bulan . " Bulan adalah: Rp " . number_format($saldo_akhir, 0, ',', '.') . "</p>";
        } else {
            echo "<p>Semua input harus diisi.</p>";
        }
    }
?>
