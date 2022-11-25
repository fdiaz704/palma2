<?php
$host = "albacete.r3smartcityvmp.com:3306";
$usuario = "albacete";
$contraseña = "H#08rpi9";
$base = "qabx834";

$conexion = new mysqli($host, $usuario, $contraseña, $base);
if ($conexion->connect_errno) {
	echo "Failed to connect to MySQL: " . $mysqli->connect_error;
	exit();
}

$result = $conexion->query("SELECT Time, temp FROM Temp_test ORDER BY id DESC LIMIT 500");
while ($r = mysqli_fetch_array($result)) {
	$temp[] = $r['temp'];
	$fecha[] = $r['Time'];
}
$respuesta = [
	"temperatura" => $temp,
	"fecha" => $fecha,
];

echo json_encode($respuesta);
