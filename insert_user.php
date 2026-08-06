<?php

include "koneksi.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$name = $conn->real_escape_string($data["name"]);
$email = $conn->real_escape_string($data["email"]);

$sql = "INSERT INTO users
(name,email,address_id,company_id,username)
VALUES
('$name','$email',1,1,'userbaru')";

if($conn->query($sql)){

    echo json_encode([
        "status"=>"success",
        "id"=>$conn->insert_id,
        "message"=>"Data berhasil disimpan."
    ]);

}else{

    echo json_encode([
        "status"=>"error",
        "message"=>$conn->error
    ]);

}