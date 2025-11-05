<?php
// Mengambil data dari form
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $nama = $_GET['nama']; // Nama Lengkap
    $tempat_lahir = $_GET['tempat_lahir']; // Tempat Lahir
    $tanggal = $_GET['tanggal']; // Tanggal Lahir
    $bulan = $_GET['bulan']; // Bulan Lahir
    $tahun = $_GET['tahun']; // Tahun Lahir
    $alamat = $_POST['alamat']; // Alamat Rumah
    $jenis_kelamin = $_GET['jenis_kelamin']; // Jenis Kelamin
    $asal_sekolah = $_GET['asal_sekolah']; // Asal Sekolah
    $nilai_uan = $_GET['nilai_uan']; // Nilai UAN

    // Menampilkan hasil
    echo "<h3>Terima kasih $nama sudah mengisi form pendaftaran.</h3>";
    echo "<p>Nama Lengkap : $nama</p>";
    echo "<p>Tempat Lahir : $tempat_lahir</p>";
    echo "<p>Tanggal Lahir : $tanggal-$bulan-$tahun</p>";
    echo "<p>Alamat Rumah : $alamat</p>";
    echo "<p>Jenis Kelamin : $jenis_kelamin</p>";
    echo "<p>Asal Sekolah : $asal_sekolah</p>";
    echo "<p>Nilai UAN : $nilai_uan</p>";
} else {
    echo "Data tidak valid.";
}
?>