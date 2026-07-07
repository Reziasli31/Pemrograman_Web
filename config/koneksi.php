<?php
$conn = new mysqli("localhost", "root", "", "restoran");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>