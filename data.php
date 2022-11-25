<?php
header('Content-Type: application/json');

$host = "albacete.r3smartcityvmp.com:3306";
$usuario = "albacete";
$contraseña = "H#08rpi9";
$base = "qabx834";

$conexion = new mysqli($host, $usuario, $contraseña, $base);
if ($conexion->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$sqlQuery = "SELECT Time, temp FROM Temp_test ORDER BY id DESC LIMIT 50";

$result = mysqli_query($conexion, $sqlQuery);

$data = array();
foreach ($result as $row) {
    $data[] = $row;
}

mysqli_close($conexion);

echo json_encode($data);
