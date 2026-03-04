<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");

include_once '../config/Database.php';
include_once '../models/reseller.php';

$database = new Database();
$db = $database->getConnection();
$reseller = new reseller($db);

$data = json_decode(file_get_contents("php://input"));

if ($data && !empty($data->id)) {
    $reseller->id = $data->id;
    $reseller->nama_lengkap = $data->nama_lengkap ?? null;
    $reseller->nama_toko = $data->nama_toko ?? null;
    $reseller->no_wa = $data->no_wa ?? null;

    if ($reseller->update()) {
        http_response_code(200);
        echo json_encode(["message" => "Profil berhasil diperbarui."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Gagal memperbarui profil."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID diperlukan."]);
}