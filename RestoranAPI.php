<?php
header('Content-Type: application/json; charset=utf-8');

$koneksi = mysqli_connect("localhost", "root", "", "restoran");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM menu";
    $query = mysqli_query($koneksi, $sql);
    $array_data = array();
    while ($data = mysqli_fetch_assoc($query)) {
        $array_data[] = $data;
    }
    echo json_encode($array_data);

} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_menu = $_POST['id_menu'];
    $nama_menu = $_POST['nama_menu'];
    $Kategori = $_POST['Kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $created_at = $_POST['created_at'];

    $sql = "INSERT INTO menu (id_menu, nama_menu, Kategori, harga, stok, created_at) 
            VALUES ('$id_menu', '$nama_menu', '$Kategori', '$harga', '$stok', '$created_at')";

    $cek = mysqli_query($koneksi, $sql);

    echo json_encode(['status' => $cek ? "berhasil" : "gagal"]);

} else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

    parse_str(file_get_contents("php://input"), $_DELETE);

    $id = $_DELETE['id_menu'] ?? null;

    $sql = "DELETE FROM menu WHERE id_menu='$id'";
    $cek = mysqli_query($koneksi, $sql);

    echo json_encode(['status' => $cek ? "berhasil" : "gagal"]);

} else if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    parse_str(file_get_contents("php://input"), $_PUT);

    $id = $_PUT['id_menu'] ?? null;
    $nama_menu = $_PUT['nama_menu'] ?? null;
    $Kategori = $_PUT['Kategori'] ?? null;
    $harga = $_PUT['harga'] ?? null;
    $stok = $_PUT['stok'] ?? null;
    $created_at = $_PUT['created_at'] ?? null;

    $sql = "UPDATE menu SET 
            nama_menu='$nama_menu', 
            Kategori='$Kategori',
            harga='$harga',
            stok='$stok',
            created_at='$created_at',
            WHERE id_menu='$id'";
    
    $cek = mysqli_query($koneksi, $sql); 

    echo json_encode(['status' => $cek ? "berhasil" : "gagal"]);
}
?>