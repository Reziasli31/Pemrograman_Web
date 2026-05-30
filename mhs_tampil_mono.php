<?php
// Koneksi database (mysqli procedural)
$host = "localhost";
$user = "root";
$pass = "";
$db = "kampus_db";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Koneksi gagal: " . mysqli_connect_error());
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        padding: 40px;
        background: #f8f8f8;
    }

    h1 {
        text-align: center;
        color: #444;
    }

    table {
        border-collapse: collapse;
        width: 60%;
        margin: 20px auto;
        background: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    th,
    td {
        padding: 12px 16px;
        border: 1px solid #ddd;
        text-align: left;
    }

    th {
        background-color: #007BFF;
        color: white;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    .btn {
        padding: 6px 12px;
        background-color: #28a745;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
    }

    .btn:hover {
        background-color: #218838;
    }

    .back-btn {
        display: block;
        text-align: center;
        margin-top: 30px;
    }
    </style>
</head>

<body>
    <?php
// Cek apakah sedang lihat detil mahasiswa
if (isset($_GET['nim'])) {
 $nim = mysqli_real_escape_string($conn, $_GET['nim']);
 $sql = "SELECT * FROM mahasiswa WHERE nim = '$nim'";
 $result = mysqli_query($conn, $sql);
 if (mysqli_num_rows($result) == 1) {
 $data = mysqli_fetch_assoc($result);
 echo "<h1>Detil Mahasiswa</h1>";
 echo "<table>";
 echo "<tr><th>NIM</th><td>" . htmlspecialchars($data['nim']) . "</td></tr>";
 echo "<tr><th>Nama</th><td>" . htmlspecialchars($data['nama_mhs']) . "</td></tr>";
 echo "<tr><th>Jenis Kelamin</th><td>" . ($data['jk'] == 'L' ? 'Laki-laki' : 'Perempuan') . "</td></tr>";
 echo "<tr><th>Tempat Lahir</th><td>" . htmlspecialchars($data['tempat_lahir']) . "</td></tr>";
 echo "<tr><th>Tanggal Lahir</th><td>" . htmlspecialchars($data['tgl_lahir']) . "</td></tr>";
 echo "</table>";
 echo "<div class='back-btn'><a class='btn' href='mhs_tampil_mono.php'>Kembali</a></div>";
 } else {
 echo "<p style='text-align:center;'>Data mahasiswa tidak ditemukan.</p>";
 }
} else {
 // Tampilkan daftar nim dan nama
 $sql = "SELECT nim, nama_mhs FROM mahasiswa";
 $result = mysqli_query($conn, $sql);
 echo "<h1>Daftar Mahasiswa</h1>";
 echo "<table>";
 echo "<tr><th>NIM</th><th>Nama</th><th>Aksi</th></tr>";
 while ($row = mysqli_fetch_assoc($result)) {
 echo "<tr>";
 echo "<td>" . htmlspecialchars($row['nim']) . "</td>";
 echo "<td>" . htmlspecialchars($row['nama_mhs']) . "</td>";
 echo "<td><a class='btn' href='?nim=" . urlencode($row['nim']) . "'>Detil</a></td>";
 echo "</tr>";
 }
 echo "</table>";
}
?>
</body>

</html>
<?php
mysqli_close($conn);
?>