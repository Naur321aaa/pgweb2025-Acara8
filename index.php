<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    // Koneksi ke Database
    $servername = "localhost"; // Nama server database
    $username = "root";         // Username database
    $password = "";             // Password database
    $dbname = "acara8";         // Nama database

    // Membuat koneksi
    $conn = new mysqli($servername, $username, $password, $dbname); 

    // Mengecek kondisi koneksi
    if ($conn->connect_error) { 
        die("Koneksi gagal: " . $conn->connect_error); 
    } 

    // Query untuk mengambil semua data dari tabel penduduk
    $sql = "SELECT * FROM data_kecamatan"; 
    $result = $conn->query($sql);
    
    echo '<a href="input/index.html" style="
        font-size:24px; 
        font-weight:bold; 
        color:#00008B;      
        text-decoration: underline; 
        text-decoration-color: #00008B;">   <!-- garis bawah biru dongker -->
        INPUT
        </a>';

    // Mengecek apakah data ada
    if ($result->num_rows > 0) { 
        // Membuat tabel HTML dan header
        echo "<table border='1' cellpadding='10' cellspacing='0'>
        <tr>
            <th>Kecamatan</th>
            <th>Longitude</th>
            <th>Latitude</th>
            <th>Luas</th>
            <th>Jumlah Penduduk</th>
        </tr>";
    
        // Output data setiap baris
        while($row = $result->fetch_assoc()) { 
            echo "<tr><td>".$row["kecamatan"]."</td><td>". 
                $row["longitude"]."</td><td align='right'>".
                $row["latitude"]."</td><td align='right'>".
                $row["luas"]."</td><td align='right'>". 
                $row["jumlah_penduduk"]."</td></tr>";
        } 
        // Menutup tabel HTML
        echo "</table>"; 
    } else { 
        // Jika tidak ada data
        echo "0 results"; 
    } 

    // Menutup koneksi
    $conn->close();  
?>
</body>
</html>
