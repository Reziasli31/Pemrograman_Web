<?php
require_once('./orm/pelangganORM.php');

$id = isset($_GET['id']) ? $_GET['id'] : null;

$pelanggan = pelangganORM::findOne($id);
$pelanggan->delete();
echo "<script>alert('Data berhasil dihapus'); window.location.href='?page=pelanggan';</script>";

?>