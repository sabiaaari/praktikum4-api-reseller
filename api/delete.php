<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan."]);
    exit;
}
include_once '../config/Database.php';

include_once '../models/reseller.php';
$database = new Database();
$db = $database->getConnection();
$reseller= new reseller($db);
$data = json_decode(file_get_contents("php://input"));
$reseller->id = $data->id;
if ($reseller->delete()) {
    http_response_code(200);
    echo json_encode(array("message" => "Data berhasil dihapus."));
} else {
    http_response_code(503);
    echo json_encode(array("message" => "Gagal menghapus data."));
}
