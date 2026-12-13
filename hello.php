<?php   

header("Content-Type: application/json");

$response = [
    "status" => "ok",
    "message" => "Hello API"
];

echo json_encode($response);

?>