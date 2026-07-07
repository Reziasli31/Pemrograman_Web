<?php
include 'config/koneksi.php';
$id = $_GET['id'];
$conn->query("DELETE FROM menu WHERE id_menu=$id");
header("Location: index.php");
?>
