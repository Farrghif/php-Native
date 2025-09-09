<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == "PUT"){
    if (isset($_GET['id'])){
        if ($_GET['id'] != ""){
            include('../connect.php');
            $id = $_GET['id'];
            $mapel = $connect->query("SELECT * FROM jadwal_olahraga WHERE id = '$id'");
            $data = $mapel->fetch_assoc();
            if ($data != null){
                $input = json_decode(file_get_contents("php://input"));
                
                if (isset($input) && !empty($input->name) && !empty($input->deskripsi) && !empty($input->guru)){
                    $name = $input->name;
                    $hariTanggal = $input->haritanggal;
                    $jamberapa = $input->jamberapa;
                    $mapel = $connect->query("UPDATE jadwal_olahraga SET name = '$name', hari/tanggal = '$haritanggal', jam berapa = '$jamberapa' WHERE id = '$id'");

                    http_response_code(201);

                    $array = [
                        'status' => 201,
                        'message' => 'success update data'
                    ];
                }
                else {
                    http_response_code(400);

                    $array = [
                        'status' => 400,
                        'message' => 'bad request'
                    ];  
                }
            }
            else {
                http_response_code(404);
                $array = [
                    'status' => 404,
                    'message' => 'not found'
                ];
            }
        }
        else {
            http_response_code(400);
            $array = [
                'status' => 400,
                'message' => 'bad request'
            ];
        }
    }
    else {
        http_response_code(400);
        $array = [
            'status' => 400,
            'message' => 'bad request'
        ];    
    }
}
else {
    http_response_code(405);

    $array =[
        'status' => 405,
        'message' => 'method not allowed'
    ];
}
echo json_encode($array);

?>