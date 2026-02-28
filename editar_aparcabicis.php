<?php
$servername = "localhost";
$username = "palma";
$password = "usrpalmabd99";
$dbname = "palma";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id'], $data['descripcion'], $data['latitud'], $data['longitud'])) {
    $id = $conn->real_escape_string($data['id']);
    $descripcion = $conn->real_escape_string($data['descripcion']);
    $latitud = $conn->real_escape_string($data['latitud']);
    $longitud = $conn->real_escape_string($data['longitud']);

    $sql = "UPDATE APARCABICIS SET apbi_description='$descripcion', apbi_latitud='$latitud', apbi_longitud='$longitud' WHERE apbi_id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Datos incompletos"]);
}

$conn->close();
