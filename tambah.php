<?php
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $conn->query("INSERT INTO menu (nama_menu, kategori, harga, stok)
                  VALUES ('$nama', '$kategori', '$harga', '$stok')");

    header("Location: index.php");
}
?>
