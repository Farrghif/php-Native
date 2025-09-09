<?php

header("Content-Type: application/json; charset=UTF-8");
header("access-control-allow-origin: *");
include("helper.php");

if ($_SERVER ["REQUEST_METHOD"] == 'GET') {
    include("../../connect.php");
    
    $read  = $connect -> query("SELECT * FROM jadwal_olahraga");
    $data = $read-> fetch_all(MYSQLI_ASSOC);
    $array_api = response_json(200, "data ditemukan", $data);
}
 else {
    $array_api = response_json(405, "Method tidak DIIZINKAN !!!");
}
echo json_encode($array_api);
?>