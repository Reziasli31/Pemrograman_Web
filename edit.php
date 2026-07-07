<?php
include 'config/koneksi.php';
$id = $_GET['id'];

// kalau tombol update ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $conn->query("UPDATE menu 
                  SET nama_menu='$nama', kategori='$kategori', harga='$harga', stok='$stok' 
                  WHERE id_menu=$id");

    header("Location: index.php");
    exit;
}

// ambil data lama untuk ditampilkan di form
$result = $conn->query("SELECT * FROM menu WHERE id_menu=$id");
$row = $result->fetch_assoc();
?>

<h3>Edit Menu</h3>
<form method="POST">
    <label>Nama Menu</label>
    <input type="text" name="nama_menu" value="<?= $row['nama_menu'] ?>" required>

    <label>Kategori</label>
    <input type="text" name="kategori" value="<?= $row['kategori'] ?>" required>

    <label>Harga</label>
    <input type="number" name="harga" value="<?= $row['harga'] ?>" required>

    <label>Stok</label>
    <input type="number" name="stok" value="<?= $row['stok'] ?>" required>

    <button type="submit" class="btn-primary">Update</button>
</form>
