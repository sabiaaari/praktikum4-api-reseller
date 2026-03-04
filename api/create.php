<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/Database.php';
include_once '../models/reseller.php';

$database = new Database();
$db = $database->getConnection();
$reseller = new reseller($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->nama_lengkap) && !empty($data->nama_toko) && !empty($data->no_wa)) {
    $reseller->nama_lengkap = $data->nama_lengkap;
    $reseller->nama_toko = $data->nama_toko;
    $reseller->no_wa = $data->no_wa;

    if ($reseller->create()) {
        http_response_code(201);
        echo json_encode(["message" => "Pendaftaran berhasil!"]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal mendaftar."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Data tidak lengkap."]);
}