<?php
header('Content-Type: application/json; charset=utf-8');

$koneksi = mysqli_connect("localhost", "root", "", "hotel");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM kata";
    $query = mysqli_query($koneksi, $sql);
    $array_data = array();
    while ($data = mysqli_fetch_assoc($query)) {
        $array_data[] = $data;
    }
    echo json_encode($array_data);

} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Tipe_kamar = $_POST['Tipe_kamar'];
    $Harga = $_POST['Harga'];
    $Status_tersedia = $_POST['Status_tersedia'];
    $Data_tamu = $_POST['Data_tamu'];           
    $Tanggal_check_in = $_POST['Tanggal_check_in'];   
    $Tanggal_check_out = $_POST['Tanggal_check_out']; 

    $sql = "INSERT INTO kata (Tipe_kamar, Harga, Status_tersedia, Data_tamu, Tanggal_check_in, Tanggal_check_out) 
            VALUES ('$Tipe_kamar', '$Harga', '$Status_tersedia', '$Data_tamu', '$Tanggal_check_in', '$Tanggal_check_out')";
    
    $cek = mysqli_query($koneksi, $sql);

    echo json_encode(['status' => $cek ? "berhasil" : "gagal"]);

} else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {

    parse_str(file_get_contents("php://input"), $_DELETE);

    $Id = $_DELETE['Id'] ?? null;

    $sql = "DELETE FROM kata WHERE Id='$Id'";
    $cek = mysqli_query($koneksi, $sql);

    echo json_encode(['status' => $cek ? "berhasil" : "gagal"]);

} else if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    parse_str(file_get_contents("php://input"), $_PUT);

    $Id = $_PUT['Id'];
    $Tipe_kamar = $_PUT['Tipe_kamar'];
    $Harga = $_PUT['Harga'];
    $Status_tersedia = $_PUT['Status_tersedia'];
    $Data_tamu = $_PUT['Data_tamu'];              
    $Tanggal_check_in = $_PUT['Tanggal_check_in'];   
    $Tanggal_check_out = $_PUT['Tanggal_check_out']; 

    $sql = "UPDATE kata SET 
            Tipe_kamar='$Tipe_kamar', 
            Harga='$Harga',
            Status_tersedia='$Status_tersedia',
            Data_tamu='$Data_tamu',
            Tanggal_check_in='$Tanggal_check_in',
            Tanggal_check_out='$Tanggal_check_out' 
            WHERE Id='$Id'";
    
    $cek = mysqli_query($koneksi, $sql); 

    echo json_encode(['status' => $cek ? "berhasil" : "gagal"]);
}
?>