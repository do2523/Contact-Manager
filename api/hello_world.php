<?php

header("Content-Type: application/json");

$response = [
    "message" => "Hello World",
    "status" => "success"
];

echo json_encode($response);

?>