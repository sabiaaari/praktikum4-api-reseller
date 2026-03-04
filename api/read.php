<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan."]);
    exit;
}
include_once '../config/Database.php';
include_once '../models/reseller.php';

$database = new Database();
$db = $database->getConnection();

$reseller = new reseller($db);
$stmt = $reseller->read();
$num = $stmt->rowCount();

if ($num > 0) {
    $reseller_arr = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);

        $reseller_item = array(
            "id" => $id,
            "kode_pendaftaran" => $kode_pendaftaran,
            "nama_lengkap" => $nama_lengkap,
            "nama_toko" => $nama_toko,
            "no_wa" => $no_wa,
            "status_pendaftaran" => $status_pendaftaran
        );

        array_push($reseller_arr, $reseller_item);
    }
    http_response_code(200);
    echo json_encode($reseller_arr);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "Data reseller tidak ditemukan."));
}
