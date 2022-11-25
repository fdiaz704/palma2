<?php
header('Content-Type: application/json');

$host="localhost";
$usuario="albacete";
$contraseña="H#08rpi9";
$base="qabx834";

$conexion= new mysqli($host, $usuario, $contraseña, $base);
if ($conexion -> connect_errno)
{
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$sqlQuery="SELECT pla_maintenance, id FROM PLAZAS WHERE pla_apbid = 524 ";

$result = mysqli_query($conexion,$sqlQuery);

$data = array();
foreach ($result as $row) {
	$data[] = $row;
}

mysqli_close($conexion);

echo json_encode($data_1);
