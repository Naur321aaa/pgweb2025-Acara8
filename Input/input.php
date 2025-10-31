<?php 
// Ambil data dari form menggunakan metode POST
$kecamatan = $_POST['kecamatan']; 
$longitude = $_POST['longitude']; 
$latitude = $_POST['latitude'];   
$luas = $_POST['luas']; 
$jumlah_penduduk = $_POST['jumlah_penduduk']; 

// Konfigurasi koneksi database (sesuaikan dengan setting MySQL)
$servername = "localhost"; // Nama server database
$username = "root";        // Username database
$password = "";    // Password database
$dbname = "acara8";       // Nama database

// Membuat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname); 

// Mengecek koneksi
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
} 

// Query SQL untuk menambahkan data baru ke tabel penduduk
$sql = "INSERT INTO data_kecamatan (kecamatan, longitude, latitude, luas, jumlah_penduduk)
        VALUES ('$kecamatan', $longitude, $latitude, $luas, $jumlah_penduduk)";

if ($conn->query($sql) === TRUE) { 
    echo '<div style="text-align:center; font-weight:bold; font-size:24px; color:green; margin-top:20px;">
            Record Berhasil Ditambahkan
        </div>';
} else { 
    echo '<div style="text-align:center; font-weight:bold; font-size:24px; color:red; margin-top:20px;">
            Error: ' . htmlspecialchars($conn->error) . '
        </div>';
}

// Menutup koneksi database
$conn->close(); 

?>