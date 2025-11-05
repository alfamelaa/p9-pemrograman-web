<?php
// Mengambil data dari form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jumlah_uang = $_POST['jumlah_uang']; // Jumlah uang yang dimiliki

    // Pecahan yang tersedia
    $pecahan = [100000, 50000, 20000, 5000, 100, 50]; 

    // Menyimpan hasil perhitungan
    $jumlah_pecahan = [];

    // Menghitung jumlah pecahan untuk setiap pecahan uang
    foreach ($pecahan as $nominal) {
        $jumlah_pecahan[$nominal] = floor($jumlah_uang / $nominal);
        $jumlah_uang -= $jumlah_pecahan[$nominal] * $nominal;
    }

    // Menampilkan hasil
    echo "<h3>Jumlah Pecahan yang Diperoleh:</h3>";
    echo "<ul>";
    foreach ($pecahan as $nominal) {
        echo "<li>Rp " . number_format($nominal, 0, ',', '.') . ": " . $jumlah_pecahan[$nominal] . " buah</li>";
    }
    echo "</ul>";
} else {
    echo "Data tidak valid.";
}
?>