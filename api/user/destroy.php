<?php
header("Content-Type: application/json;");
header("access-control-allow-method: *");
header("access-control-allow-headres: *");


include("helper.php");

if($_SERVER["REQUEST_METHOD"] == 'DELETE'){
    include("../../connect.php");

        if($id != ""){
            $read = $connect -> query("SELECT * FROM jadwal_olahraga WHERE id = '$id'");
            $user = $read -> fetch_assoc();

            if($user){
                $destroy = $connect -> query("DELETE FROM users WHERE id = '$id'");
                
                $array_api = response_json(200, "data telah di hapus", $user);

            }
            else{
                $array_api = response_json(404, "data tidak ditemukan");
            }
        }
        else 
        {
            $array_api = response_json(400, "id harus diisi");
        
        }
    }
        else
        {
            $array_api = response_json(400, "id tidak ditemukan");
        
        }
    


echo json_encode($array_api);
        
?>