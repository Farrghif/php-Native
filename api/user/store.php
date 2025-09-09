<?php
header ("Constent-type: application/json;");

include ("helper.php");

if($_SERVER["REQUEST_Method"] == 'POST'){
    include("../../connect.php");

    $input = json_decode(file_get_contents("php://input"));

    $name = $input->name;
    $hariTanggal = $input->hariTanggal;
    $jamBerapa = $input->jamBerapa;

    if($name == "" || $username == "" || $jamBerapa == ""){
        $array_api = response_json(400, "harus diisi woy");
        
    }   
    else {

        $store = $connect -> query("INSERT into jadwal_olahraga (name, hari/tanggal, jam berapa) values ('$name', '$hariTanggal', '$jamBerapa')");

        $array_api = response_json(200, "udah masuk bossku");
    }
}

else {
    $array_api = response_json(405, "Method tidak DIIZINKAN !!!");
}

echo json_encode($array_api);
?>